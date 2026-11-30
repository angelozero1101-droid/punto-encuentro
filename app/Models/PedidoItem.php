<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoItem extends Model
{
    protected $fillable = ['pedido_id', 'plato_id', 'cantidad', 'precio', 'option_amount', 'selected_options'];

    protected $casts = [
        'selected_options' => 'array',
    ];

    public function plato()
    {
        return $this->belongsTo(Plato::class);
    }
}
