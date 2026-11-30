<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $casts = [
        'fecha_pago' => 'datetime',
        'scheduled_for' => 'datetime',
    ];

    protected $fillable = [
        'cliente',
        'telefono',
        'direccion',
        'indicaciones',
        'total',
        'estado',
        'tipo_entrega',
        'subtotal',
        'delivery_km',
        'delivery_fee',
        'delivery_latitude',
        'delivery_longitude',
        'metodo_pago',
        'yape_comprobante',
        'estado_pago',
        'fecha_pago',
        'tracking_token',
        'scheduled_for',
        'scheduled_for_source',
        'discount_amount',
        'coupon_code',
        'delivery_zone_id',
        'delivery_zone_name',
        'user_id',
        'points_redeemed',
        'points_discount_amount',
        'points_refunded_at',
    ];

    public function items()
    {
        return $this->hasMany(PedidoItem::class);
    }
}
