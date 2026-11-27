<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [
        'slug', 'name', 'instructions', 'account_name', 'account_number',
        'bank_name', 'routing_number', 'swift_code', 'paypal_email',
        'paypal_link', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
