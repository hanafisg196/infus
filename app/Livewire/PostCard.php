<?php

namespace App\Livewire;

use App\Models\Post;
use App\Support\EmbedResolver;
use Livewire\Component;

class PostCard extends Component
{
    public int $postId;

    public function retry(EmbedResolver $resolver): void
    {
        $post = Post::find($this->postId);

        if ($post) {
            $resolver->forget($post->url);
        }
    }

    public function render(EmbedResolver $resolver)
    {
        $post = Post::with(['platform', 'user.opd'])->find($this->postId);

        if (!$post) {
            return '<div></div>';
        }

        return view('livewire.post-card', [
            'post' => $post,
            'e' => $resolver->resolve($post->url),
        ]);
    }
}
