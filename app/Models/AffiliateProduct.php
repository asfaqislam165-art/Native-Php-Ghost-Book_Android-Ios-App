<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateProduct extends Model
{
    protected $fillable = ['name', 'category', 'image', 'description', 'affiliate_url', 'commission_rate', 'is_active', 'click_count'];

    protected function casts(): array
    {
        return ['commission_rate' => 'decimal:2', 'is_active' => 'boolean', 'click_count' => 'integer'];
    }
}
