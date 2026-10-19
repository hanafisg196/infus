<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmbedResolver
{
    private const BROWSER_UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124 Safari/537.36';

    public function resolve(string $url): ?array
    {
        $cached = Cache::get($this->embedKey($url));
        if ($cached !== null) {
            return $cached === false ? null : $cached;
        }

        $embed = match ($this->detectPlatform($url)) {
            'youtube' => $this->youtube($url),
            'instagram' => $this->instagram($url),
            'tiktok' => $this->tiktok($url),
            'facebook' => $this->facebook($url),
            default => null,
        };

        $failed = $embed === null || ($embed['unresolved'] ?? false);

        if ($failed) {
            // Jejak untuk debugging: lihat storage/logs/laravel.log
            Log::notice('Embed gagal di-resolve', [
                'url' => $url,
                'platform' => $this->detectPlatform($url),
                'result' => $embed === null ? 'null' : 'unresolved',
                'href' => $embed['href'] ?? null,
            ]);
        }

        Cache::put($this->embedKey($url), $embed ?? false, $failed ? now()->addMinutes(10) : now()->addDays(30));

        return $embed;
    }

    /** Hapus cache supaya "Coba lagi" benar-benar resolve ulang. */
    public function forget(string $url): void
    {
        Cache::forget($this->embedKey($url));
        Cache::forget('resolve:' . md5($url));
        Cache::forget('resolve-fail:' . md5($url));
    }

    private function embedKey(string $url): string
    {
        return 'embed:v5:' . md5($url);
    }

    private function detectPlatform(string $url): ?string
    {
        $host = $this->host($url);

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
            $url = $this->resolveRedirect($url, self::BROWSER_UA);
        }

        $path = parse_url($url, PHP_URL_PATH) ?? '';
        if (str_contains($path, '/share/')) {
            return null;
        }

        if (!preg_match('#/(p|reel|reels|tv)/([\w-]+)#', $path, $m)) {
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
            $url = $this->resolveRedirect($url, self::BROWSER_UA);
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
    private function facebook(string $url): array
    {
        $canonical = $this->cleanFacebookUrl($url);

        if ($this->needsResolve($canonical)) {
            $canonical = $this->cleanFacebookUrl($this->resolveRedirect($canonical));
        }

        $unresolved = $this->needsResolve($canonical) || str_contains($canonical, '/login') || !$this->isEmbeddableFacebook($canonical) || !$this->pluginRenders($canonical); // <— baru

        // /share/v/ dan /share/r/ sudah ter-resolve di atas; deteksi dari hasil akhir
        $isVideo = (bool) preg_match('#/(watch|reel|reels|videos)\b|[?&]v=\d+#', $canonical);

        return [
            'platform' => 'facebook',
            'href' => $canonical,
            'type' => $isVideo ? 'video' : 'post',
            'unresolved' => $unresolved,
            'src' => 'https://www.facebook.com/plugins/' . ($isVideo ? 'video' : 'post') . '.php?' . http_build_query(['href' => $canonical, 'show_text' => 'true', 'width' => 500]),
        ];
    }
    private function pluginRenders(string $href): bool
    {
        try {
            $res = Http::timeout(3)
                ->connectTimeout(1)
                ->withHeaders(['User-Agent' => self::BROWSER_UA])
                ->withOptions(['allow_redirects' => false])
                ->get('https://www.facebook.com/plugins/post.php', ['href' => $href]);

            return $res->status() === 200; // 3xx atau 400 = tidak bisa di-embed
        } catch (Throwable) {
            return true; // jangan blokir kalau cuma timeout
        }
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

    private function needsResolve(string $url): bool
    {
        return str_contains($url, '/share/') || $this->host($url) === 'fb.watch';
    }

    private function isEmbeddableFacebook(string $url): bool
    {
        $path = parse_url($url, PHP_URL_PATH) ?? '';

        if (in_array($path, ['', '/'], true) || str_contains($url, '/login') || str_contains($path, '/share/')) {
            return false;
        }

        return (bool) preg_match('#/(posts|videos|reel|watch|photos?|permalink\.php|story\.php)\b#', $path);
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

        $final = $url;

        try {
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
