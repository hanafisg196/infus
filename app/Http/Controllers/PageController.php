<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class PageController extends Controller
{
    public function test()
    {
        $urls = ['https://www.facebook.com/share/p/19omaCNXW1/', 'https://www.facebook.com/share/p/1Gg9n7ihHR/', 'https://www.facebook.com/share/v/1PMW7hJPFV/'];

        $facebookPosts = collect($urls)->map(fn($url) => $this->facebookEmbed($url));

        return view('welcome', compact('facebookPosts'));
    }

    private function facebookEmbed(string $url): array
    {
        $final = $url;

        try {
            Http::timeout(5)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; facebookexternalhit/1.1)'])
                ->withOptions([
                    'on_stats' => function ($stats) use (&$final) {
                        $final = (string) $stats->getEffectiveUri();
                    },
                ])
                ->get($url);
        } catch (\Throwable $e) {
            // abaikan, pakai URL asli
        }

        $resolved = !str_contains($final, 'login') && !str_contains($final, '/share/');
        $canonical = $this->cleanFacebookUrl($resolved ? $final : $url);
        $isVideo = (bool) preg_match('#/(watch|reel|videos)\b|/share/[vr]/#', $canonical);

        return ['href' => $canonical, 'type' => $isVideo ? 'video' : 'post'];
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
}
