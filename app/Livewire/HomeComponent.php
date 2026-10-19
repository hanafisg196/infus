<?php

namespace App\Livewire;

use App\Models\Opd;
use App\Models\Platform;
use App\Models\Post;
use App\Support\EmbedResolver;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Url;
use Livewire\Component;

class HomeComponent extends Component
{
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

    public function retry(int $postId, EmbedResolver $resolver): void
    {
        if ($post = Post::find($postId)) {
            $resolver->forget($post->url);
        }
    }

    public function render(EmbedResolver $resolver)
    {
        $ids = Post::query()
            ->when($this->opd !== '', fn($q) => $q->whereHas('user', fn($u) => $u->where('opd_id', $this->opd)))
            ->when($this->platform !== '', fn($q) => $q->where('platform_id', $this->platform))
            ->latest()
            ->limit($this->perPage + 1)
            ->pluck('id');

        $hasMore = $this->perPage < 100 && $ids->count() > $this->perPage;

        $pageIds = $ids->take($this->perPage)->values();

        $posts = Post::with(['platform', 'user.opd'])
            ->whereIn('id', $pageIds)
            ->get()
            ->sortBy(fn($p) => $pageIds->search($p->id))
            ->values();

        $embeds = $posts->mapWithKeys(fn($p) => [$p->id => $resolver->resolve($p->url)]);

        $opds = collect(
            Cache::remember(
                'home:opds:v3',
                3600,
                fn() => Opd::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn($o) => ['id' => $o->id, 'name' => $o->name])
                    ->all(),
            ),
        )->map(fn($o) => (object) $o);

        $opdCounts = collect(
            Cache::remember(
                'home:opd-counts:v3',
                300,
                fn() => Post::join('users', 'users.id', '=', 'posts.user_id')
                    ->selectRaw('users.opd_id, count(*) as c')
                    ->groupBy('users.opd_id')
                    ->pluck('c', 'opd_id')
                    ->all(),
            ),
        );

        $platforms = collect(
            Cache::remember(
                'home:platforms:v3',
                3600,
                fn() => Platform::query()
                    ->get(['id', 'name'])
                    ->map(fn($p) => ['id' => $p->id, 'name' => $p->name])
                    ->all(),
            ),
        )->map(fn($p) => (object) $p);

        return view('livewire.home-component', [
            'posts' => $posts,
            'embeds' => $embeds,
            'hasMore' => $hasMore,
            'opds' => $opds,
            'opdCounts' => $opdCounts,
            'platforms' => $platforms,
            'opdName' => $opds->firstWhere('id', (int) $this->opd)?->name ?? 'Semua OPD',
        ]);
    }

    public function placeholder()
    {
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
}