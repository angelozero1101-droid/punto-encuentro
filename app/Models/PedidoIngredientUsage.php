<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoIngredientUsage extends Model
{
    protected $fillable = [
        'pedido_id',
        'ingredient_id',
        'ingredient_name',
        'unit',
        'quantity',
    ];
}
