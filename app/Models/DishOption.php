<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DishOption extends Model
{
    protected $fillable = ['plato_id', 'name', 'group_name', 'type', 'price_delta', 'active'];

    protected $casts = [
        'price_delta' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function plato(): BelongsTo
    {
        return $this->belongsTo(Plato::class);
    }
}
