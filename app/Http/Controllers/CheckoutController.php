<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Plato;
use App\Models\RestaurantSetting;
use App\Models\Coupon;
use App\Models\DeliveryZone;
use App\Models\DishOption;
use App\Models\Ingredient;
use App\Models\RecipeItem;
use App\Models\PedidoIngredientUsage;
use App\Models\LoyaltyTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutController extends Controller
{
    public function mostrar()
    {
        $carrito = session()->get('carrito', []);

        if (empty($carrito)) {
            return redirect()->route('menu')->with('warning', 'Tu carrito está vacío.');
        }

        $total = collect($carrito)->sum(fn ($item) => ((float) $item['precio'] + (float) ($item['option_amount'] ?? 0)) * (int) $item['cantidad']);
        $restaurante = RestaurantSetting::current();
        $acceptingNow = $restaurante['accepting_orders'] && RestaurantSetting::openAt(now());
        if (! $acceptingNow && ! $restaurante['allow_scheduled_orders']) {
            return redirect()->route('menu')->with('warning', 'El restaurante no está recibiendo pedidos por el momento.');
        }
        $deliveryHabilitado = $this->deliveryHabilitado($restaurante);
        $tipoEntrega = old('tipo_entrega', $deliveryHabilitado ? 'delivery' : 'recojo');
        $yapeQrExiste = $this->yapeQrDisponible($restaurante);
        $metodoPago = $yapeQrExiste ? old('metodo_pago', 'yape') : 'efectivo';
        $yapeQrUrl = str_starts_with((string) ($restaurante['yape_qr_image'] ?? ''), 'images/yape/')
            ? Storage::disk('public')->url($restaurante['yape_qr_image'])
            : asset($restaurante['yape_qr_image'] ?? '');
        $zonasDelivery = DeliveryZone::query()->where('active', true)->orderBy('name')->get();
        $pointsBalance = auth()->user()?->points_balance ?? 0;

        return view('checkout', compact(
            'carrito',
            'total',
            'restaurante',
            'deliveryHabilitado',
            'tipoEntrega',
            'yapeQrExiste',
            'metodoPago',
            'yapeQrUrl',
            'acceptingNow',
            'zonasDelivery',
            'pointsBalance'
        ));
    }

    public function procesar(Request $request)
    {
        $data = $request->validate([
            'cliente' => ['required', 'string', 'max:100'],
            'telefono' => ['required', 'string', 'max:20'],
            'tipo_entrega' => ['required', 'in:delivery,recojo'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'delivery_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'delivery_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'indicaciones' => ['nullable', 'string', 'max:500'],
            'scheduled_for' => ['nullable', 'date', 'after:now'],
            'coupon_code' => ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9_-]+$/'],
            'delivery_zone_id' => ['nullable', 'integer', 'exists:delivery_zones,id'],
            'points_to_redeem' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'metodo_pago' => ['required', 'in:yape,efectivo'],
            'items' => [$request->expectsJson() ? 'required' : 'nullable', 'array', 'min:1'],
            'items.*.plato_id' => ['required_with:items', 'integer', 'min:1'],
            'items.*.cantidad' => ['required_with:items', 'integer', 'min:1', 'max:99'],
            'items.*.options' => ['nullable', 'array', 'max:10'],
            'items.*.options.*' => ['required', 'integer', 'distinct'],
            'yape_comprobante' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
                'dimensions:max_width=5000,max_height=5000',
            ],
        ]);

        $restaurante = RestaurantSetting::current();
        $acceptingNow = $restaurante['accepting_orders'] && RestaurantSetting::openAt(now());
        if (! $acceptingNow && empty($data['scheduled_for'])) {
            throw ValidationException::withMessages([
                'scheduled_for' => 'El restaurante está cerrado en este horario. Elige una hora programada.',
            ]);
        }
        if (! empty($data['scheduled_for']) && ! $restaurante['allow_scheduled_orders']) {
            throw ValidationException::withMessages([
                'scheduled_for' => 'Los pedidos programados no están habilitados actualmente.',
            ]);
        }
        if (! empty($data['scheduled_for'])
            && now()->parse($data['scheduled_for'])->lt(now()->addMinutes($restaurante['estimated_prep_minutes']))) {
            throw ValidationException::withMessages([
                'scheduled_for' => 'La hora programada debe dejar al menos ' . $restaurante['estimated_prep_minutes'] . ' minutos de preparación.',
            ]);
        }
        if (! empty($data['scheduled_for']) && ! RestaurantSetting::openAt(now()->parse($data['scheduled_for']))) {
            throw ValidationException::withMessages([
                'scheduled_for' => 'La hora elegida está fuera del horario de atención.',
            ]);
        }

        if ($data['tipo_entrega'] === 'delivery') {
            $restaurante = RestaurantSetting::current();
            if (! $this->deliveryHabilitado($restaurante)) {
                throw ValidationException::withMessages([
                    'tipo_entrega' => 'El delivery aún no está habilitado. Falta configurar la ubicación del restaurante.',
                ]);
            }

            $request->validate([
                'direccion' => ['required', 'string', 'max:255'],
                'delivery_latitude' => ['required', 'numeric', 'between:-90,90'],
                'delivery_longitude' => ['required', 'numeric', 'between:-180,180'],
            ]);
            $zonas = DeliveryZone::query()->where('active', true)->count();
            if ($zonas > 0 && empty($data['delivery_zone_id'])) {
                throw ValidationException::withMessages([
                    'delivery_zone_id' => 'Selecciona tu zona de reparto para calcular la tarifa.',
                ]);
            }
        }
        if ($data['tipo_entrega'] === 'recojo' && ! empty($data['delivery_zone_id'])) {
            throw ValidationException::withMessages([
                'delivery_zone_id' => 'No se puede seleccionar una zona de delivery para recojo.',
            ]);
        }

        $pointsToRedeem = (int) ($data['points_to_redeem'] ?? 0);
        $user = $request->user();
        if ($pointsToRedeem > 0) {
            $pointsPerRedemption = $restaurante['loyalty_redeem_points'];
            if (! $restaurante['loyalty_enabled'] || ! $user || $pointsToRedeem % $pointsPerRedemption !== 0) {
                throw ValidationException::withMessages([
                    'points_to_redeem' => 'El canje requiere una cuenta con sesión iniciada y múltiplos de '
                        . $pointsPerRedemption . ' puntos.',
                ]);
            }
            if ($pointsToRedeem > $user->points_balance) {
                throw ValidationException::withMessages([
                    'points_to_redeem' => 'No tienes suficientes puntos para este canje.',
                ]);
            }
        }

        if ($data['metodo_pago'] === 'efectivo' && $request->hasFile('yape_comprobante')) {
            throw ValidationException::withMessages([
                'yape_comprobante' => 'El comprobante solo se puede adjuntar si eliges pagar con Yape.',
            ]);
        }

        $restaurante = RestaurantSetting::current();
        if ($data['metodo_pago'] === 'yape' && ! $this->yapeQrDisponible($restaurante)) {
            throw ValidationException::withMessages([
                'metodo_pago' => 'El restaurante aún no ha configurado su QR de Yape. Elige efectivo o avísanos.',
            ]);
        }

        $carrito = [];
        if ($request->expectsJson()) {
            foreach ($data['items'] as $item) {
                $optionIds = array_map('intval', $item['options'] ?? []);
                sort($optionIds);
                $lineKey = (int) $item['plato_id'] . ($optionIds === [] ? '' : '-' . implode('-', $optionIds));
                $quantity = (int) $item['cantidad'];

                if (isset($carrito[$lineKey])) {
                    $quantity += $carrito[$lineKey]['cantidad'];
                    if ($quantity > 99) {
                        throw ValidationException::withMessages([
                            'items' => 'La cantidad máxima por combinación es 99.',
                        ]);
                    }
                }

                $carrito[$lineKey] = [
                    'id' => (int) $item['plato_id'],
                    'cantidad' => $quantity,
                    'option_ids' => $optionIds,
                ];
            }
        } else {
            $carrito = session()->get('carrito', []);
        }

        if (empty($carrito)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'No hay productos en el carrito.'], 422);
            }

            return redirect()->route('menu')->with('warning', 'No hay productos en el carrito.');
        }

        $platoKeys = collect($carrito)->pluck('id')->unique()->values()->all();
        $platos = Plato::availableForOrdering()
            ->whereIn('id', $platoKeys)
            ->get()
            ->keyBy('id');

        if ($platos->count() !== count($platoKeys)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Un plato de tu carrito ya no está disponible. Revísalo antes de confirmar.',
                ], 422);
            }

            return redirect()->route('carrito.ver')
                ->with('warning', 'Un plato de tu carrito ya no está disponible. Revísalo antes de confirmar.');
        }

        foreach ($carrito as $item) {
            $plato = $platos->get($item['id']);
            if (! $plato->esta_disponible || ($plato->stock !== null && $item['cantidad'] > $plato->stock)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'No hay suficientes unidades disponibles de ' . $plato->nombre . '. Actualiza el carrito.',
                    ], 422);
                }

                return redirect()->route('carrito.ver')
                    ->with('warning', 'No hay suficientes unidades disponibles de ' . $plato->nombre . '. Actualiza el carrito.');
            }
        }

        $deliveryKm = null;
        $deliveryFee = 0.0;
        $deliveryZone = null;

        if ($data['tipo_entrega'] === 'delivery') {
            $deliveryKm = $this->distanciaEnKilometros(
                (float) $data['delivery_latitude'],
                (float) $data['delivery_longitude'],
                (float) $restaurante['latitude'],
                (float) $restaurante['longitude']
            );
            $deliveryZone = ! empty($data['delivery_zone_id'])
                ? DeliveryZone::query()->where('active', true)->find($data['delivery_zone_id'])
                : null;
            if (! empty($data['delivery_zone_id']) && ! $deliveryZone) {
                throw ValidationException::withMessages([
                    'delivery_zone_id' => 'La zona seleccionada ya no está disponible.',
                ]);
            }
            $deliveryFee = $deliveryZone
                ? (float) $deliveryZone->fee
                : round($deliveryKm * (float) $restaurante['delivery_rate_per_km'], 2);
            $maxDeliveryKm = $deliveryZone?->max_km ?? $restaurante['max_delivery_km'];
            if ($maxDeliveryKm !== null && $deliveryKm > $maxDeliveryKm) {
                throw ValidationException::withMessages([
                    'delivery_latitude' => 'La dirección está fuera de la zona de reparto (máximo ' . number_format($maxDeliveryKm, 1) . ' km).',
                ]);
            }
        }

        $comprobantePath = null;
        $transaccionCompletada = false;
        $userId = $user?->id;

        try {
            if ($data['metodo_pago'] === 'yape' && $request->hasFile('yape_comprobante')) {
                // El disco local apunta a storage/app/private y no se expone con storage:link.
                $comprobantePath = $request->file('yape_comprobante')->store('yape-comprobantes', 'local');

                if ($comprobantePath === false) {
                    throw new RuntimeException('No se pudo guardar el comprobante privado de Yape.');
                }
            }

            $pedido = DB::transaction(function () use (
                $data,
                $carrito,
                $deliveryKm,
                $deliveryFee,
                $comprobantePath,
                $platoKeys,
                $restaurante,
                $deliveryZone,
                $userId,
                $pointsToRedeem
            ) {
                $platosBloqueados = Plato::whereIn('id', $platoKeys)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');
                if ($platosBloqueados->count() !== count($platoKeys)) {
                    throw ValidationException::withMessages([
                        'carrito' => 'Un plato ya no está disponible. Actualiza el carrito antes de confirmar.',
                    ]);
                }

                $optionIds = collect($carrito)
                    ->flatMap(fn (array $item) => $item['option_ids'] ?? [])
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->sort()
                    ->values();
                $options = DishOption::query()
                    ->whereIn('id', $optionIds)
                    ->where('active', true)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');
                if ($options->count() !== $optionIds->count()) {
                    throw ValidationException::withMessages([
                        'carrito' => 'Una opción seleccionada ya no está disponible. Actualiza el carrito.',
                    ]);
                }

                $recipeRows = RecipeItem::query()
                    ->whereIn('plato_id', $platoKeys)
                    ->orderBy('ingredient_id')
                    ->get();
                $ingredientIds = $recipeRows->pluck('ingredient_id')->unique()->sort()->values();
                $ingredients = Ingredient::query()
                    ->whereIn('id', $ingredientIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');
                $ingredientUsage = [];
                foreach ($carrito as $item) {
                    foreach ($recipeRows->where('plato_id', $item['id']) as $recipe) {
                        $ingredient = $ingredients->get($recipe->ingredient_id);
                        if (! $ingredient || ! $ingredient->active) {
                            throw ValidationException::withMessages([
                                'carrito' => 'Un ingrediente de una receta ya no está activo. Comunícate con el restaurante.',
                            ]);
                        }
                        $ingredientUsage[$recipe->ingredient_id] = ($ingredientUsage[$recipe->ingredient_id] ?? 0)
                            + ((float) $recipe->quantity * (int) $item['cantidad']);
                    }
                }
                foreach ($ingredientUsage as $ingredientId => $quantity) {
                    $ingredient = $ingredients->get($ingredientId);
                    if ((float) $ingredient->stock + 0.000001 < $quantity) {
                        throw ValidationException::withMessages([
                            'carrito' => 'No hay suficiente ' . $ingredient->name . ' para preparar el pedido.',
                        ]);
                    }
                }

                if ($deliveryZone) {
                    $deliveryZone = DeliveryZone::query()
                        ->where('active', true)
                        ->lockForUpdate()
                        ->find($deliveryZone->id);
                    if (! $deliveryZone) {
                        throw ValidationException::withMessages([
                            'delivery_zone_id' => 'La zona seleccionada dejó de estar disponible.',
                        ]);
                    }
                    $maxDistance = $deliveryZone->max_km ?? $restaurante['max_delivery_km'];
                    if ($maxDistance !== null && $deliveryKm > $maxDistance) {
                        throw ValidationException::withMessages([
                            'delivery_zone_id' => 'La dirección está fuera del límite de esta zona.',
                        ]);
                    }
                    $deliveryFee = (float) $deliveryZone->fee;
                }

                $subtotalActual = 0.0;
                foreach ($carrito as $lineKey => &$item) {
                    $plato = $platosBloqueados->get($item['id']);
                    if (! $plato->esta_disponible || ($plato->stock !== null && $item['cantidad'] > $plato->stock)) {
                        throw ValidationException::withMessages([
                            'carrito' => 'No hay suficientes unidades disponibles de ' . $plato->nombre . '. Actualiza el carrito.',
                        ]);
                    }
                    $item['nombre'] = $plato->nombre;
                    $item['precio'] = (float) $plato->precio;
                    $selected = collect($item['option_ids'] ?? [])
                        ->map(fn ($id) => $options->get((int) $id))
                        ->filter();
                    if ($selected->contains(fn (DishOption $option) => (int) $option->plato_id !== (int) $plato->id)) {
                        throw ValidationException::withMessages([
                            'carrito' => 'Una opción seleccionada no corresponde a su plato.',
                        ]);
                    }
                    if ($selected->where('type', 'variant')->groupBy('group_name')->contains(fn ($group) => $group->count() > 1)) {
                        throw ValidationException::withMessages([
                            'carrito' => 'Elige una sola variante por grupo.',
                        ]);
                    }
                    $item['option_amount'] = (float) $selected->sum('price_delta');
                    if ($item['precio'] + $item['option_amount'] < 0) {
                        throw ValidationException::withMessages([
                            'carrito' => 'El precio final de una opción no puede ser negativo.',
                        ]);
                    }
                    $item['options'] = $selected->map(fn (DishOption $option) => [
                        'id' => $option->id,
                        'name' => $option->name,
                        'group_name' => $option->group_name,
                        'type' => $option->type,
                        'price_delta' => (float) $option->price_delta,
                    ])->values()->all();
                    $subtotalActual += ($item['precio'] + $item['option_amount']) * (int) $item['cantidad'];
                    if ($plato->stock !== null) {
                        $plato->decrement('stock', (int) $item['cantidad']);
                    }
                }
                unset($item);
                $subtotalActual = round($subtotalActual, 2);
                $coupon = null;
                $discountAmount = 0.0;
                $couponCode = strtoupper(trim((string) ($data['coupon_code'] ?? '')));
                if ($couponCode !== '') {
                    $coupon = Coupon::query()->where('code', $couponCode)->lockForUpdate()->first();
                    if (! $coupon
                        || ! $coupon->active
                        || ($coupon->starts_at && $coupon->starts_at->isFuture())
                        || ($coupon->ends_at && $coupon->ends_at->isPast())
                        || $subtotalActual < (float) $coupon->minimum_subtotal
                        || ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses)) {
                        throw ValidationException::withMessages([
                            'coupon_code' => 'El código no es válido, venció o no cumple las condiciones de compra.',
                        ]);
                    }

                    $discountAmount = $coupon->discount_type === 'percentage'
                        ? round($subtotalActual * (float) $coupon->discount_value / 100, 2)
                        : min($subtotalActual, (float) $coupon->discount_value);
                }
                    $pointsDiscount = 0.0;
                    $customer = $userId
                        ? User::query()->lockForUpdate()->findOrFail($userId)
                        : null;
                    if ($pointsToRedeem > 0) {
                        if (! $restaurante['loyalty_enabled'] || ! $customer
                            || $pointsToRedeem > $customer->points_balance) {
                            throw ValidationException::withMessages([
                                'points_to_redeem' => 'El saldo de puntos cambió. Actualiza y vuelve a intentarlo.',
                            ]);
                        }
                        $pointsDiscount = round(
                            ($pointsToRedeem / $restaurante['loyalty_redeem_points'])
                            * $restaurante['loyalty_redeem_amount'],
                            2
                        );
                        if ($pointsDiscount > $subtotalActual - $discountAmount) {
                            throw ValidationException::withMessages([
                                'points_to_redeem' => 'El canje supera el saldo de compra después de otros descuentos.',
                            ]);
                        }
                    }
                    $totalActual = round($subtotalActual - $discountAmount - $pointsDiscount + $deliveryFee, 2);
                $programado = ! empty($data['scheduled_for'])
                    ? $data['scheduled_for']
                    : (! $restaurante['accepting_orders']
                        ? now()->addMinutes($restaurante['estimated_prep_minutes'])
                        : null);

                $pedido = Pedido::create([
                    'cliente' => trim($data['cliente']),
                    'telefono' => trim($data['telefono']),
                    'direccion' => $data['tipo_entrega'] === 'delivery'
                        ? trim($data['direccion'])
                        : 'Recojo en el restaurante',
                    'tipo_entrega' => $data['tipo_entrega'],
                    'indicaciones' => trim((string) ($data['indicaciones'] ?? '')) ?: null,
                    'subtotal' => $subtotalActual,
                    'delivery_km' => $deliveryKm,
                    'delivery_fee' => $deliveryFee,
                    'delivery_latitude' => $data['tipo_entrega'] === 'delivery' ? $data['delivery_latitude'] : null,
                    'delivery_longitude' => $data['tipo_entrega'] === 'delivery' ? $data['delivery_longitude'] : null,
                    'total' => $totalActual,
                    'estado' => 'pendiente',
                    'metodo_pago' => $data['metodo_pago'],
                    'yape_comprobante' => $comprobantePath,
                    'estado_pago' => $data['metodo_pago'] === 'yape' ? 'pendiente' : 'no_aplica',
                    'tracking_token' => (string) Str::uuid(),
                    'scheduled_for' => $programado,
                    'scheduled_for_source' => ! empty($data['scheduled_for']) ? 'cliente' : ($programado ? 'automatico' : null),
                    'discount_amount' => $discountAmount,
                    'coupon_code' => $coupon?->code,
                    'points_discount_amount' => $pointsDiscount,
                    'points_redeemed' => $pointsToRedeem,
                    'user_id' => $userId,
                    'delivery_zone_id' => $deliveryZone?->id,
                    'delivery_zone_name' => $deliveryZone?->name,
                ]);
                $coupon?->increment('used_count');

                foreach ($carrito as $item) {
                    PedidoItem::create([
                        'pedido_id' => $pedido->id,
                        'plato_id' => $item['id'],
                        'cantidad' => (int) $item['cantidad'],
                        'precio' => (float) $item['precio'],
                        'option_amount' => (float) $item['option_amount'],
                        'selected_options' => $item['options'],
                    ]);
                }
                foreach ($ingredientUsage as $ingredientId => $quantity) {
                    $ingredient = $ingredients->get($ingredientId);
                    $ingredient->decrement('stock', $quantity);
                    PedidoIngredientUsage::create([
                        'pedido_id' => $pedido->id,
                        'ingredient_id' => $ingredient->id,
                        'ingredient_name' => $ingredient->name,
                        'unit' => $ingredient->unit,
                        'quantity' => $quantity,
                    ]);
                }
                if ($customer && $pointsToRedeem > 0) {
                    $customer->decrement('points_balance', $pointsToRedeem);
                    LoyaltyTransaction::create([
                        'user_id' => $customer->id,
                        'pedido_id' => $pedido->id,
                        'action' => 'redeem',
                        'points' => -$pointsToRedeem,
                        'description' => 'Canje en pedido #' . $pedido->id,
                    ]);
                }

                return $pedido;
            });

            $transaccionCompletada = true;
        } finally {
            if (! $transaccionCompletada && $comprobantePath !== null) {
                Storage::disk('local')->delete($comprobantePath);
            }
        }

        if ($request->expectsJson()) {
            $restaurant = RestaurantSetting::current();
            $qrImage = (string) ($restaurant['yape_qr_image'] ?? '');
            $qrExists = $qrImage !== ''
                && ! str_contains($qrImage, '..')
                && ! str_starts_with($qrImage, '/')
                && (str_starts_with($qrImage, 'images/yape/')
                    ? Storage::disk('public')->exists($qrImage)
                    : is_file(public_path($qrImage)));
            $qrUrl = ! $qrExists
                ? null
                : (str_starts_with($qrImage, 'images/yape/')
                    ? Storage::disk('public')->url($qrImage)
                    : asset($qrImage));

            return response()->json([
                'data' => [
                    'id' => $pedido->id,
                    'status' => $pedido->estado,
                    'payment_status' => $pedido->estado_pago,
                    'subtotal' => (float) $pedido->subtotal,
                    'delivery_fee' => (float) $pedido->delivery_fee,
                    'total' => (float) $pedido->total,
                    'tracking_token' => $pedido->tracking_token,
                    'tracking_url' => route('v1.orders.track', [
                        'pedido' => $pedido,
                        'token' => $pedido->tracking_token,
                    ]),
                    'yape' => [
                        'phone' => trim((string) ($restaurant['yape_phone'] ?? '')),
                        'recipient' => trim((string) ($restaurant['yape_recipient'] ?? '')),
                        'qr_image_url' => $qrUrl,
                    ],
                ],
            ], 201);
        }

        session()->forget('carrito');

        return redirect()->to(URL::temporarySignedRoute(
            'pedido.gracias',
            now()->addHours(2),
            ['pedido' => $pedido]
        ))->with('tracking_url', route('pedido.seguimiento', [
            'pedido' => $pedido,
            'token' => $pedido->tracking_token,
        ]));
    }

    public function subirComprobante(Request $request, Pedido $pedido)
    {
        // La firma temporal permite subir sin cuenta; el middleware limita el enlace a 24 horas.
        $request->validate([
            'yape_comprobante' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
                'dimensions:max_width=5000,max_height=5000',
            ],
        ]);

        abort_unless($pedido->metodo_pago === 'yape', 404);
        abort_if($pedido->estado_pago === 'verificado', 409, 'Este pago ya fue verificado.');
        abort_if($pedido->estado === 'cancelado', 409, 'No se puede adjuntar un pago a un pedido cancelado.');

        $rutaAnterior = $pedido->yape_comprobante;
        $nuevaRuta = $request->file('yape_comprobante')->store('yape-comprobantes', 'local');

        if ($nuevaRuta === false) {
            throw new RuntimeException('No se pudo guardar el comprobante privado de Yape.');
        }

        $actualizacionCompletada = false;

        try {
            $pedido->update([
                'yape_comprobante' => $nuevaRuta,
                'estado_pago' => 'pendiente',
                'fecha_pago' => null,
            ]);
            $actualizacionCompletada = true;
        } finally {
            if (! $actualizacionCompletada) {
                Storage::disk('local')->delete($nuevaRuta);
            }
        }

        if ($rutaAnterior
            && $rutaAnterior !== $nuevaRuta
            && str_starts_with($rutaAnterior, 'yape-comprobantes/')) {
            Storage::disk('local')->delete($rutaAnterior);
        }

        return redirect()->to(URL::temporarySignedRoute(
            'pedido.gracias',
            now()->addHours(2),
            ['pedido' => $pedido]
        ))->with('success', 'Comprobante enviado. El restaurante revisará el pago.');
    }

    private function deliveryHabilitado(?array $restaurante = null): bool
    {
        $restaurante ??= RestaurantSetting::current();
        $latitud = $restaurante['latitude'] ?? null;
        $longitud = $restaurante['longitude'] ?? null;
        $tarifa = (float) ($restaurante['delivery_rate_per_km'] ?? 0);

        return $latitud !== null
            && $longitud !== null
            && $latitud >= -90 && $latitud <= 90
            && $longitud >= -180 && $longitud <= 180
            && $tarifa > 0;
    }

    private function yapeQrDisponible(?array $restaurante = null): bool
    {
        $restaurante ??= RestaurantSetting::current();
        $imagen = (string) ($restaurante['yape_qr_image'] ?? '');

        if ($imagen === '' || str_contains($imagen, '..') || str_starts_with($imagen, '/')) {
            return false;
        }

        if (str_starts_with($imagen, 'images/yape/')) {
            return Storage::disk('public')->exists($imagen);
        }

        return is_file(public_path($imagen));
    }

    private function distanciaEnKilometros(
        float $latitudCliente,
        float $longitudCliente,
        float $latitudRestaurante,
        float $longitudRestaurante
    ): float {
        $radioTierraKm = 6371.0088;
        $latitudDelta = deg2rad($latitudRestaurante - $latitudCliente);
        $longitudDelta = deg2rad($longitudRestaurante - $longitudCliente);
        $a = sin($latitudDelta / 2) ** 2
            + cos(deg2rad($latitudCliente))
            * cos(deg2rad($latitudRestaurante))
            * sin($longitudDelta / 2) ** 2;
        $a = min(1, max(0, $a));

        return round($radioTierraKm * 2 * atan2(sqrt($a), sqrt(1 - $a)), 2);
    }
}
