<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Throwable;

class HomeComponent extends Component
{
    public array $posts = [];

    public function mount()
    {
        $urls = ['https://www.tiktok.com/@leon.111219/video/7681679249559883021', 'https://www.tiktok.com/@princessqailula30/video/7671655071356030216?is_from_webapp=1&sender_device=pc', 'https://www.facebook.com/share/p/19omaCNXW1/', 'https://www.facebook.com/share/p/1Gg9n7ihHR/', 'https://www.facebook.com/share/v/1PMW7hJPFV/', 'https://youtu.be/fJRKLxvCJC8?si=ZjIcrx9JCzqV-hCM', 'https://www.tiktok.com/@kominfo.tanah.dat/video/7391706279091129606?is_from_webapp=1&sender_device=pc&web_id=7684641877291402760', 'https://www.instagram.com/reel/DeCpj9-SM7q/?utm_source=ig_web_copy_link&cplk=MzRlODBiNWFlZA==&srtk=MzRlODBiNWFlZA==', 'https://www.tiktok.com/@kominfo.tanah.dat/video/7371633690989874437?is_from_webapp=1&sender_device=pc&web_id=7684641877291402760'];

        $this->posts = collect($urls)->map(fn($url) => $this->buildEmbed(trim($url)))->filter()->values()->all();
    }

    public function placeholder()
    {
        return <<<'HTML'
        <div class="py-5 text-center text-muted">Memuat konten...</div>
        HTML;
    }

    public function render()
    {
        return view('livewire.home-component');
    }

    private function buildEmbed(string $url): ?array
    {
        return match ($this->detectPlatform($url)) {
            'youtube' => $this->youtube($url),
            'instagram' => $this->instagram($url),
            'tiktok' => $this->tiktok($url),
            'facebook' => $this->facebook($url),
            default => null,
        };
    }

    private function detectPlatform(string $url): ?string
    {
        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');
        $host = preg_replace('/^(www\.|m\.)/', '', $host);

        return match (true) {
            in_array($host, ['youtube.com', 'youtu.be', 'music.youtube.com']) => 'youtube',
            in_array($host, ['instagram.com', 'instagr.am']) => 'instagram',
            $host === 'tiktok.com' || str_ends_with($host, '.tiktok.com') => 'tiktok',
            in_array($host, ['facebook.com', 'fb.com', 'fb.watch']) => 'facebook',
            default => null,
        };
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
    private function facebook(string $url): array
    {
        $final = $this->resolveRedirect($url);
        $resolved = !str_contains($final, 'login') && !str_contains($final, '/share/');
        $canonical = $this->cleanFacebookUrl($resolved ? $final : $url);
        $isVideo = (bool) preg_match('#/(watch|reel|videos)\b|/share/[vr]/#', $canonical);

        return [
            'platform' => 'facebook',
            'href' => $canonical,
            'type' => $isVideo ? 'video' : 'post',
        ];
    }

    private function cleanFacebookUrl(string $url): string
    {
        $parts = parse_url($url);
        parse_str($parts['query'] ?? '', $query);

        foreach (['mibextid', 'rdid', 'share_url', '__cft__', '__tn__', 'fbclid', 'ref'] as $k) {
            unset($query[$k]);
        }

        return ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? 'www.facebook.com') . ($parts['path'] ?? '/') . ($query ? '?' . http_build_query($query) : '');
    }

    // ---------- Util ----------
    private function resolveRedirect(string $url, string $ua = 'Mozilla/5.0 (compatible; facebookexternalhit/1.1)'): string
    {
        $key = 'resolve:' . md5($url);
        $failKey = 'resolve-fail:' . md5($url);

        // sudah pernah berhasil
        if ($hit = Cache::get($key)) {
            return $hit;
        }
        if (Cache::has($failKey)) {
            return $url;
        }

        $final = $url;

        try {
            Http::timeout(5)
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

        if ($final !== $url && !str_contains($final, 'login')) {
            Cache::put($key, $final, now()->addDay()); // berhasil: simpan 1 hari
        } else {
            Cache::put($failKey, true, now()->addMinutes(10)); // gagal: istirahat 10 menit
        }

        return $final;
    }
}
