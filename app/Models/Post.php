<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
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
