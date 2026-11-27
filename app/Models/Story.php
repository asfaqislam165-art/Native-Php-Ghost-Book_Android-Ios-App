<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Story extends Model
{
    protected $fillable = [
        'category_id',
        'serial_number',
        'title',
        'slug',
        'cover_image',
        'content',
        'is_published',
        'is_premium',
        'price_usd',
        'audio_file',
        'audio_is_premium',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_premium' => 'boolean',
            'price_usd' => 'decimal:2',
            'audio_is_premium' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function favourites(): HasMany
    {
        return $this->hasMany(Favourite::class);
    }

    public function isFavouritedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->favourites()->where('user_id', $user->id)->exists();
    }
}
