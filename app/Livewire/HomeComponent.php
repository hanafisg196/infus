<?php

namespace App\Livewire;

use App\Models\Opd;
use App\Models\Platform;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Attributes\Url;
use Livewire\Component;
use Throwable;

class HomeComponent extends Component
{
    private int $httpBudget = 3;
    private bool $deferred = false;
    #[Url(as: 'opd', except: '')]
    public string $opd = '';
    #[Url(as: 'platform', except: '')]
    public string $platform = '';

    public int $perPage = 10;

    public function updatedOpd(): void
    {
        $this->perPage = 10;
    }

    public function updatedPlatform(): void
    {
        $this->perPage = 10;
    }

    public function loadMore(): void
    {
        $this->perPage = min($this->perPage + 10, 100);
    }

    public function resetFilters(): void
    {
        $this->reset(['opd', 'platform']);
        $this->perPage = 10;
    }

    public function render()
    {
        $query = Post::with(['platform', 'user.opd'])
            ->when($this->opd !== '', fn($q) => $q->whereHas('user', fn($u) => $u->where('opd_id', $this->opd)))
            ->when($this->platform !== '', fn($q) => $q->where('platform_id', $this->platform))
            ->latest();
        $rows = $query->limit($this->perPage + 1)->get();
        $hasMore = $rows->count() > $this->perPage;

        $posts = $rows->take($this->perPage)->each(function ($post) {
            $post->embed = $this->buildEmbed($post->url);
        });

        $opds = Opd::orderBy('name')->get(['id', 'name']);
        $opdCounts = Post::join('users', 'users.id', '=', 'posts.user_id')->selectRaw('users.opd_id, count(*) as c')->groupBy('users.opd_id')->pluck('c', 'opd_id');

        return view('livewire.home-component', [
            'posts' => $posts,
            'hasMore' => $hasMore,
            'opds' => $opds,
            'opdCounts' => $opdCounts,
            'platforms' => Platform::all(),
            'opdName' => $opds->firstWhere('id', (int) $this->opd)?->name ?? 'Semua OPD',
        ]);
    }

    public function placeholder()
    {
        // [rasio, vertikal?] — variasi tinggi supaya terlihat seperti feed sungguhan
        $cards = '';
        foreach ([['16 / 9', false], ['9 / 16', true], ['16 / 9', false], ['4 / 5', false], ['16 / 9', false], ['9 / 16', true]] as [$ratio, $vertical]) {
            $box = 'width:100%;aspect-ratio:' . $ratio . ';border-radius:12px;' . ($vertical ? 'max-width:325px;margin-inline:auto;' : '');

            $cards .= '<article class="post" aria-hidden="true">' . '<div class="post-head">' . '<span class="sk" style="width:90px;height:14px"></span>' . '<span class="sk" style="width:120px;height:12px;margin-left:auto"></span>' . '</div>' . '<div class="post-body"><div class="sk" style="' . $box . '"></div></div>' . '</article>';
        }

        $chips = str_repeat('<span class="sk" style="width:86px;height:40px;border-radius:14px"></span>', 5);

        return <<<HTML
        <div aria-busy="true">
            <style>
                .sk {
                    display: block;
                    border-radius: 8px;
                    background: linear-gradient(100deg,
                        color-mix(in srgb, var(--ink, #0e1330) 7%, transparent) 30%,
                        color-mix(in srgb, var(--ink, #0e1330) 15%, transparent) 50%,
                        color-mix(in srgb, var(--ink, #0e1330) 7%, transparent) 70%);
                    background-size: 250% 100%;
                    animation: sk-shimmer 1.4s linear infinite;
                }
                @keyframes sk-shimmer {
                    from { background-position: 150% 0; }
                    to { background-position: -100% 0; }
                }
                @media (prefers-reduced-motion: reduce) { .sk { animation: none; } }
            </style>
            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:.75rem 1rem;margin-bottom:1.5rem">
                <span class="sk" style="width:min(360px,100%);height:58px;border-radius:18px"></span>
                {$chips}
            </div>
            <section class="feed">{$cards}</section>
        </div>
        HTML;
    }

    private function embedKey(string $url): string
    {
        return 'embed:v4:' . md5($url);
    }

    private function buildEmbed(string $url): ?array
    {
        $cached = Cache::get($this->embedKey($url));
        if ($cached !== null) {
            return $cached === false ? null : $cached;
        }

        $this->deferred = false;

        $embed = match ($this->detectPlatform($url)) {
            'youtube' => $this->youtube($url),
            'instagram' => $this->instagram($url),
            'tiktok' => $this->tiktok($url),
            'facebook' => $this->facebook($url),
            default => null,
        };

        if ($this->deferred) {
            return $embed;
        }

        $failed = $embed === null || ($embed['unresolved'] ?? false);
        Cache::put($this->embedKey($url), $embed ?? false, $failed ? now()->addMinutes(10) : now()->addDays(30));

        return $embed;
    }

    private function detectPlatform(string $url): ?string
    {
        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');
        $host = preg_replace('/^(www\.|m\.|web\.|mbasic\.|l\.)/', '', $host);

        return match (true) {
            in_array($host, ['youtube.com', 'youtu.be', 'music.youtube.com']) => 'youtube',
            in_array($host, ['instagram.com', 'instagr.am']) => 'instagram',
            $host === 'tiktok.com' || str_ends_with($host, '.tiktok.com') => 'tiktok',
            in_array($host, ['facebook.com', 'fb.com', 'fb.watch']) => 'facebook',
            default => null,
        };
    }
    private function host(string $url): string
    {
        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');

        return preg_replace('/^(www\.|m\.|web\.|mbasic\.|l\.)/', '', $host);
    }

    // ---------- YouTube ----------
    private function youtube(string $url): ?array
    {
        $p = parse_url($url);
        $host = preg_replace('/^(www\.|m\.)/', '', strtolower($p['host'] ?? ''));
        $path = $p['path'] ?? '';
        $id = null;

        if ($host === 'youtu.be') {
            $id = explode('/', trim($path, '/'))[0] ?: null;
        } else {
            parse_str($p['query'] ?? '', $q);
            $id = $q['v'] ?? null;

            if (!$id && preg_match('#/(shorts|embed|live)/([\w-]{6,})#', $path, $m)) {
                $id = $m[2];
            }
        }

        if (!$id) {
            return null;
        }

        return [
            'platform' => 'youtube',
            'href' => $url,
            'src' => 'https://www.youtube-nocookie.com/embed/' . $id,
            'short' => str_contains($path, '/shorts/'),
        ];
    }

    // ---------- Instagram ----------
    private function instagram(string $url): ?array
    {
        if (str_contains(parse_url($url, PHP_URL_PATH) ?? '', '/share/')) {
            $url = $this->resolveRedirect($url);
        }

        if (!preg_match('#/(p|reel|reels|tv)/([\w-]+)#', parse_url($url, PHP_URL_PATH) ?? '', $m)) {
            return null;
        }

        $type = $m[1] === 'reels' ? 'reel' : $m[1];

        return [
            'platform' => 'instagram',
            'href' => "https://www.instagram.com/{$type}/{$m[2]}/",
            'src' => "https://www.instagram.com/{$type}/{$m[2]}/embed/",
        ];
    }

    // ---------- TikTok ----------
    private function tiktok(string $url): ?array
    {
        if (!preg_match('#/(video|photo)/(\d+)#', $url)) {
            $url = $this->resolveRedirect($url, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124 Safari/537.36');
        }

        if (!preg_match('#/(video|photo)/(\d+)#', $url, $m)) {
            return null;
        }

        return [
            'platform' => 'tiktok',
            'href' => strtok($url, '?'),
            'src' => 'https://www.tiktok.com/player/v1/' . $m[2] . '?description=1&music_info=1&rel=0',
        ];
    }

    // ---------- Facebook ----------
    private function needsResolve(string $url): bool
    {
        return str_contains($url, '/share/') || $this->host($url) === 'fb.watch';
    }
    private function isEmbeddableFacebook(string $url): bool
    {
        $path = parse_url($url, PHP_URL_PATH) ?? '';

        if (in_array($path, ['', '/'], true) || str_contains($url, '/login')) {
            return false;
        }

        return (bool) preg_match('#/(posts|videos|reel|watch|photos?|permalink\.php|story\.php)\b|/share/[pvr]/#', $path);
    }
    private function facebook(string $url): array
    {
        $canonical = $this->cleanFacebookUrl($url);

        if ($this->needsResolve($canonical)) {
            $canonical = $this->cleanFacebookUrl($this->resolveRedirect($canonical));
        }

        $unresolved = $this->needsResolve($canonical) || str_contains($canonical, '/login') || !$this->isEmbeddableFacebook($canonical);

        $isVideo = (bool) preg_match('#/(watch|reel|videos)\b|/share/[vr]/#', $canonical);

        return [
            'platform' => 'facebook',
            'href' => $canonical,
            'type' => $isVideo ? 'video' : 'post',
            'unresolved' => $unresolved,
            'src' => 'https://www.facebook.com/plugins/' . ($isVideo ? 'video' : 'post') . '.php?' . http_build_query(['href' => $canonical, 'show_text' => 'true', 'width' => 500]),
        ];
    }

    private function cleanFacebookUrl(string $url): string
    {
        $parts = parse_url($url);
        parse_str($parts['query'] ?? '', $query);

        foreach (['mibextid', 'rdid', 'share_url', '__cft__', '__tn__', 'fbclid', 'ref'] as $k) {
            unset($query[$k]);
        }

        $host = $this->host($url);
        $host = $host === 'fb.watch' ? 'fb.watch' : 'www.facebook.com';

        return 'https://' . $host . ($parts['path'] ?? '/') . ($query ? '?' . http_build_query($query) : '');
    }

    // ---------- Util ----------
    private function resolveRedirect(string $url, string $ua = 'Mozilla/5.0 (compatible; facebookexternalhit/1.1)'): string
    {
        $key = 'resolve:' . md5($url);
        $failKey = 'resolve-fail:' . md5($url);

        if ($hit = Cache::get($key)) {
            return $hit;
        }
        if (Cache::has($failKey)) {
            return $url;
        }

        // BATAS 1: jumlah HTTP per render
        if ($this->httpBudget <= 0) {
            $this->deferred = true; // hasil belum final, jangan di-cache
            return $url;
        }
        $this->httpBudget--;

        $final = $url;

        try {
            // BATAS 2: waktu tunggu per request
            Http::timeout(2)
                ->connectTimeout(1)
                ->withHeaders(['User-Agent' => $ua])
                ->withOptions([
                    'on_stats' => function ($stats) use (&$final) {
                        $final = (string) $stats->getEffectiveUri();
                    },
                ])
                ->get($url);
        } catch (Throwable $e) {
            // abaikan
        }

        if (str_contains($final, 'login')) {
            parse_str(parse_url($final, PHP_URL_QUERY) ?? '', $q);
            if (!empty($q['next']) && !str_contains($q['next'], '/share/')) {
                $final = $q['next'];
            }
        }

        if ($final !== $url && !str_contains($final, 'login')) {
            Cache::put($key, $final, now()->addDays(30));

            return $final;
        }

        Cache::put($failKey, true, now()->addMinutes(10));

        return $url;
    }
}
