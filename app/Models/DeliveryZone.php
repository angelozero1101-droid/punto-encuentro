<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryZone extends Model
{
    protected $fillable = ['name', 'fee', 'max_km', 'active'];

    protected $casts = [
        'fee' => 'decimal:2',
        'max_km' => 'decimal:2',
        'active' => 'boolean',
    ];
}
