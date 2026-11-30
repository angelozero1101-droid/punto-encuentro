<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use App\Models\Pedido;
use App\Models\Plato;
use App\Models\RestaurantSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class StorefrontController extends Controller
{
    public function menu(): JsonResponse
    {
        $restaurant = RestaurantSetting::current();
        $qrImage = (string) ($restaurant['yape_qr_image'] ?? '');
        $qrExists = $qrImage !== ''
            && ! str_contains($qrImage, '..')
            && ! str_starts_with($qrImage, '/')
            && (str_starts_with($qrImage, 'images/yape/')
                ? Storage::disk('public')->exists($qrImage)
                : is_file(public_path($qrImage)));

        $dishes = Plato::availableForOrdering()
            ->with('options')
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get()
            ->map(function (Plato $dish): array {
                $imageUrl = $dish->imagen_url;

                return [
                    'id' => $dish->id,
                    'name' => $dish->nombre,
                    'description' => $dish->descripcion,
                    'category' => $dish->categoria,
                    'price' => (float) $dish->precio,
                    'image_url' => $imageUrl
                        ? (filter_var($imageUrl, FILTER_VALIDATE_URL) ? $imageUrl : url($imageUrl))
                        : null,
                    'options' => $dish->options->map(fn ($option): array => [
                        'id' => $option->id,
                        'name' => $option->name,
                        'group_name' => $option->group_name,
                        'type' => $option->type,
                        'price_delta' => (float) $option->price_delta,
                    ])->values(),
                ];
            })
            ->values();

        return response()->json([
            'data' => [
                'restaurant' => [
                    'name' => 'Punto de Encuentro',
                    'address' => trim((string) ($restaurant['address'] ?? '')),
                    'whatsapp_number' => preg_replace('/\D+/', '', (string) ($restaurant['whatsapp_number'] ?? '')),
                    'accepting_orders' => (bool) ($restaurant['accepting_orders'] ?? true)
                        && RestaurantSetting::openAt(now()),
                    'allow_scheduled_orders' => (bool) ($restaurant['allow_scheduled_orders'] ?? false),
                    'estimated_prep_minutes' => (int) ($restaurant['estimated_prep_minutes'] ?? 30),
                    'delivery_enabled' => ($restaurant['latitude'] ?? null) !== null
                        && ($restaurant['longitude'] ?? null) !== null
                        && (float) ($restaurant['delivery_rate_per_km'] ?? 0) > 0,
                    'delivery_rate_per_km' => (float) ($restaurant['delivery_rate_per_km'] ?? 0),
                    'max_delivery_km' => $restaurant['max_delivery_km'] ?? null,
                    'zones' => DeliveryZone::query()
                        ->where('active', true)
                        ->orderBy('name')
                        ->get(['id', 'name', 'fee', 'max_km'])
                        ->map(fn (DeliveryZone $zone): array => [
                            'id' => $zone->id,
                            'name' => $zone->name,
                            'fee' => (float) $zone->fee,
                            'max_km' => $zone->max_km === null ? null : (float) $zone->max_km,
                        ])
                        ->values(),
                    'yape' => [
                        'available' => $qrExists,
                        'phone' => trim((string) ($restaurant['yape_phone'] ?? '')),
                        'recipient' => trim((string) ($restaurant['yape_recipient'] ?? '')),
                        'qr_image_url' => $qrExists
                            ? (str_starts_with($qrImage, 'images/yape/')
                                ? Storage::disk('public')->url($qrImage)
                                : asset($qrImage))
                            : null,
                    ],
                ],
                'dishes' => $dishes,
            ],
        ]);
    }

    public function track(Pedido $pedido, string $token): JsonResponse
    {
        abort_unless(
            $pedido->tracking_token && hash_equals($pedido->tracking_token, $token),
            404
        );

        $pedido->load('items.plato');

        return response()->json([
            'data' => [
                'id' => $pedido->id,
                'status' => $pedido->estado,
                'payment_method' => $pedido->metodo_pago,
                'payment_status' => $pedido->estado_pago,
                'subtotal' => (float) $pedido->subtotal,
                'delivery_fee' => (float) $pedido->delivery_fee,
                'total' => (float) $pedido->total,
                'delivery_type' => $pedido->tipo_entrega,
                'scheduled_for' => $pedido->scheduled_for?->toIso8601String(),
                'created_at' => $pedido->created_at?->toIso8601String(),
                'items' => $pedido->items->map(fn ($item): array => [
                    'name' => $item->plato?->nombre ?? 'Plato',
                    'quantity' => (int) $item->cantidad,
                    'unit_price' => (float) $item->precio,
                    'options' => $item->selected_options ?? [],
                ])->values(),
            ],
        ]);
    }
}
