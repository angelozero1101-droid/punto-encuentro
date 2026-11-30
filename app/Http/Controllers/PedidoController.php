<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\RestaurantSetting;
use Illuminate\Support\Facades\URL;

class PedidoController extends Controller
{
    public function gracias(Pedido $pedido)
    {
        $pedido->load('items.plato');
        $estimatedPrepMinutes = RestaurantSetting::current()['estimated_prep_minutes'];
        $trackingUrl = $pedido->tracking_token
            ? route('pedido.seguimiento', ['pedido' => $pedido, 'token' => $pedido->tracking_token])
            : null;

        $detalle = $pedido->items
            ->map(fn ($item) => $item->cantidad . 'x ' . ($item->plato?->nombre ?? 'Plato'))
            ->implode(', ');

        $tipoEntrega = $pedido->tipo_entrega === 'recojo' ? 'Recojo en restaurante' : 'Delivery';
        $mensaje = urlencode(
            "Hola Punto de Encuentro, soy {$pedido->cliente}. Pedido #{$pedido->id}: {$detalle}. "
            . "Modalidad: {$tipoEntrega}. Dirección: {$pedido->direccion}. "
            . "Subtotal: S/ {$pedido->subtotal}; delivery: S/ {$pedido->delivery_fee}; total: S/ {$pedido->total}"
        );
        $numeroWhatsApp = preg_replace('/\D+/', '', (string) (RestaurantSetting::current()['whatsapp_number'] ?? ''));
        $whatsapp = $numeroWhatsApp !== ''
            ? 'https://wa.me/' . $numeroWhatsApp . '?text=' . $mensaje
            : null;
        $comprobanteUrl = $pedido->metodo_pago === 'yape' && $pedido->estado_pago !== 'verificado'
            ? URL::temporarySignedRoute(
                'pedido.comprobante',
                now()->addHours(24),
                ['pedido' => $pedido]
            )
            : null;

        return view('gracias', compact('pedido', 'whatsapp', 'comprobanteUrl', 'trackingUrl', 'estimatedPrepMinutes'));
    }

    public function seguimiento(Pedido $pedido, string $token)
    {
        abort_unless(
            $pedido->tracking_token && hash_equals($pedido->tracking_token, $token),
            404
        );

        $pedido->load('items.plato');

        return view('pedido-seguimiento', compact('pedido'));
    }
}
