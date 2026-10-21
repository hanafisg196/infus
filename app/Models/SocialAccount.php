<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SocialAccount extends Model
{

    protected $table = 'social_accounts';

    protected $fillable = [
        'user_id',
        'platform_id',
        'page_id',
        'page_name',
        'access_token',
        'token_expires_at',
        'last_synced_at',
    ];

    protected $hidden = [
        'access_token',
    ];

    protected function casts(): array
    {
        return [
            'access_token'     => 'encrypted',
            'token_expires_at' => 'datetime',
            'last_synced_at'   => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}