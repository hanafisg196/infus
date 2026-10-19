<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected static function booted(): void
    {
        static::saved(function (self $post) {
            $resolver = app(\App\Support\EmbedResolver::class);
            $resolver->forget($post->url);
            $resolver->resolve($post->url);
        });
    }
    protected $fillable = ['url', 'judul', 'user_id', 'platform_id'];

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
