<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SponsoredCampaign extends Model
{
    protected $fillable = ['name', 'brand_name', 'description', 'image', 'video', 'destination_url', 'campaign_revenue', 'starts_at', 'ends_at', 'is_active'];

    protected function casts(): array
    {
        return ['campaign_revenue' => 'decimal:2', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_active' => 'boolean'];
    }
}
