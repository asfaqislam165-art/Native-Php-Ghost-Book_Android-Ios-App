<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipPlan extends Model
{
    protected $fillable = [
        'name', 'slug', 'monthly_price_usd', 'yearly_price_usd',
        'duration_days', 'benefits', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price_usd' => 'decimal:2',
            'yearly_price_usd' => 'decimal:2',
            'duration_days' => 'integer',
            'benefits' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
