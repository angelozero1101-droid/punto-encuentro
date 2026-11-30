<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    protected $fillable = ['name', 'unit', 'stock', 'low_stock_threshold', 'active'];

    protected $casts = [
        'stock' => 'decimal:3',
        'low_stock_threshold' => 'decimal:3',
        'active' => 'boolean',
    ];

    public function recipes(): HasMany
    {
        return $this->hasMany(RecipeItem::class);
    }
}
