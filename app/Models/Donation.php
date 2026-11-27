<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = ['user_id', 'provider', 'provider_transaction_id', 'amount', 'currency', 'type', 'status'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }
}
