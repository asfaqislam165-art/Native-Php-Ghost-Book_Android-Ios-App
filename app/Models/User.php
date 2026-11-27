<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'avatar',
        'password',
        'membership_tier',
        'membership_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'membership_expires_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function favourites(): HasMany
    {
        return $this->hasMany(Favourite::class);
    }

    public function favouriteStories(): BelongsToMany
    {
        return $this->belongsToMany(Story::class, 'favourites')->withTimestamps();
    }

    public function storyPurchases(): HasMany
    {
        return $this->hasMany(StoryPurchase::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function hasActiveMembership(): bool
    {
        return in_array($this->membership_tier, ['premium', 'ultimate'], true)
            && ($this->membership_expires_at === null || $this->membership_expires_at->isFuture());
    }

    public function canAccessPremiumStories(): bool
    {
        return $this->isAdmin() || $this->hasActiveMembership();
    }

    public function hasPurchasedStory(Story $story): bool
    {
        return $this->storyPurchases()->where('story_id', $story->id)
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->exists();
    }
}
