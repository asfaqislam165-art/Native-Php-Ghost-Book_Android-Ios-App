<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdEvent extends Model
{
    protected $fillable = ['advertisement_id', 'user_id', 'event_type', 'placement', 'ip_hash', 'user_agent'];
}
