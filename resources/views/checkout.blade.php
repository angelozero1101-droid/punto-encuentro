@extends('layout')

@section('content')
    <div class="container py-5">
        <div class="shopper-page-heading">
            <span class="shopper-page-eyebrow">02 / CONFIRMACIÓN</span>
            <h1>Finalizar pedido</h1>
            <p>Elige delivery o recojo y confirma tus datos.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-7 order-2 order-lg-1">
                <div class="card border-0 shadow-sm summary-box">
                    <div class="card-body p-4 p-lg-5">
                        <form action="{{ route('pedido.guardar') }}" method="POST" enctype="multipart/form-data" id="checkoutForm">
                            @csrf

                            <h3 class="h5 fw-bold mb-3 checkout-section-title">1. Datos de contacto</h3>
                            <div class="mb-3">
                                <label for="cliente" class="form-label fw-semibold">Nombre completo</label>
                                <input type="text" class="form-control" id="cliente" name="cliente" value="{{ old('cliente') }}" autocomplete="name" required>
                            </div>
                            <div class="mb-4">
                                <label for="telefono" class="form-label fw-semibold">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" value="{{ old('telefono') }}" autocomplete="tel" placeholder="Ej. 987654321" required>
                            </div>

                            <h3 class="h5 fw-bold mb-3 checkout-section-title">2. Modalidad de entrega</h3>
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="delivery-choice border rounded-4 p-3 w-100 h-100 d-flex gap-3 align-items-start" for="tipo_delivery">
                                        <input class="form-check-input mt-1" type="radio" name="tipo_entrega" id="tipo_delivery" value="delivery"
                                            @checked($deliveryHabilitado && $tipoEntrega === 'delivery') @disabled(! $deliveryHabilitado)>
                                        <span>
                                            <strong>Delivery</strong><br>
                                            <small class="text-muted">
                                                @if ($deliveryHabilitado)
                                                    Tarifa de S/ {{ number_format($restaurante['delivery_rate_per_km'], 2) }} por km en línea recta.
                                                    @if ($restaurante['max_delivery_km'])
                                                        Máximo {{ number_format($restaurante['max_delivery_km'], 1) }} km.
                                                    @endif
                                                @else
                                                    Disponible cuando se configuren las coordenadas del restaurante.
                                                @endif
                                            </small>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <label class="delivery-choice border rounded-4 p-3 w-100 h-100 d-flex gap-3 align-items-start" for="tipo_recojo">
                                        <input class="form-check-input mt-1" type="radio" name="tipo_entrega" id="tipo_recojo" value="recojo"
                                            @checked(! $deliveryHabilitado || $tipoEntrega === 'recojo')>
                                        <span><strong>Recojo en el restaurante</strong><br><small class="text-muted">Sin costo de delivery.</small></span>
                                    </label>
                                </div>
                            </div>

                            <div id="deliveryFields" class="mb-4" @if (! $deliveryHabilitado || $tipoEntrega !== 'delivery') hidden @endif>
                                <h3 class="h5 fw-bold mb-3">Ubicación de entrega</h3>
                                <div class="mb-3">
                                    <label for="direccion" class="form-label fw-semibold">Dirección completa</label>
                                    <textarea class="form-control" id="direccion" name="direccion" rows="3" autocomplete="street-address" placeholder="Calle, número, distrito y referencias">{{ old('direccion') }}</textarea>
                                </div>
                                @if ($zonasDelivery->isNotEmpty())
                                    <div class="mb-3">
                                        <label for="delivery_zone_id" class="form-label fw-semibold">Zona de reparto</label>
                                        <select class="form-select" name="delivery_zone_id" id="delivery_zone_id">
                                            <option value="">Selecciona tu zona</option>
                                            @foreach ($zonasDelivery as $zona)
                                                <option value="{{ $zona->id }}" data-fee="{{ $zona->fee }}" data-max-km="{{ $zona->max_km }}" @selected((string) old('delivery_zone_id') === (string) $zona->id)>
                                                    {{ $zona->name }} · S/ {{ number_format($zona->fee, 2) }}{{ $zona->max_km ? ' · hasta ' . number_format($zona->max_km, 1) . ' km' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('delivery_zone_id')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                @endif

                                <div class="delivery-location-help mb-3">
                                    <p class="mb-3">Comparte el punto donde recibirás tu pedido para calcular el costo de delivery.</p>
                                    <div class="d-flex gap-2 flex-wrap align-items-center">
                                        <button type="button" id="getLocation" class="btn btn-primary">📍 Detectar mi ubicación</button>
                                        <span id="locationStatus" class="small text-muted" role="status" aria-live="polite">Aún no has compartido tu ubicación.</span>
                                    </div>
                                </div>

                                <details id="manualLocation" class="delivery-manual-location" @if (old('delivery_latitude') || old('delivery_longitude') || $errors->has('delivery_latitude') || $errors->has('delivery_longitude')) open @endif>
                                    <summary>¿No puedes usar GPS? Ingresar coordenadas manualmente</summary>
                                    <p class="small text-muted mt-2">En la aplicación de mapas que prefieras, copia las coordenadas decimales del punto de entrega. El primer número es la latitud y el segundo la longitud; por ejemplo: -12.02, -76.91.</p>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <label for="delivery_latitude" class="form-label">Latitud de entrega</label>
                                            <input type="number" step="any" min="-90" max="90" class="form-control" id="delivery_latitude" name="delivery_latitude" value="{{ old('delivery_latitude') }}" inputmode="decimal" @if ($errors->has('delivery_latitude')) aria-describedby="deliveryLatitudeError" aria-invalid="true" @endif>
                                            @error('delivery_latitude')<div id="deliveryLatitudeError" class="text-danger small mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="delivery_longitude" class="form-label">Longitud de entrega</label>
                                            <input type="number" step="any" min="-180" max="180" class="form-control" id="delivery_longitude" name="delivery_longitude" value="{{ old('delivery_longitude') }}" inputmode="decimal" @if ($errors->has('delivery_longitude')) aria-describedby="deliveryLongitudeError" aria-invalid="true" @endif>
                                            @error('delivery_longitude')<div id="deliveryLongitudeError" class="text-danger small mt-1">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </details>
                                <p class="small text-muted mt-2 mb-0">La ubicación se calcula en esta página y se envía al restaurante al confirmar el pedido. El cobro final se calcula en el servidor.</p>
                            </div>

                            <h3 class="h5 fw-bold mb-3 checkout-section-title">3. Fecha de entrega</h3>
                            @if (! $acceptingNow)
                                <div class="alert alert-warning">
                                    El restaurante no recibe pedidos inmediatos. Puedes dejar un pedido programado.
                                </div>
                            @endif
                            @if ($restaurante['allow_scheduled_orders'])
                                <div class="mb-4">
                                    <label for="scheduled_for" class="form-label fw-semibold">Programar para una fecha y hora (opcional)</label>
                                    <input
                                        type="datetime-local"
                                        class="form-control"
                                        id="scheduled_for"
                                        name="scheduled_for"
                                        value="{{ old('scheduled_for') }}"
                                        min="{{ now()->addMinutes($restaurante['estimated_prep_minutes'])->format('Y-m-d\TH:i') }}"
                                        @required(! $acceptingNow)>
                                    <div class="form-text">Tiempo estimado de preparación: {{ $restaurante['estimated_prep_minutes'] }} minutos.</div>
                                    @error('scheduled_for')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            @endif

                            <h3 class="h5 fw-bold mb-3 checkout-section-title">4. Promoción</h3>
                            <div class="mb-4">
                                <label for="coupon_code" class="form-label">Código de descuento <span class="text-muted">(opcional)</span></label>
                                <input type="text" class="form-control text-uppercase" id="coupon_code" name="coupon_code" value="{{ old('coupon_code') }}" maxlength="40" autocomplete="off">
                                <div class="form-text">El código se validará junto con el pedido. Si no tienes uno, deja el campo vacío.</div>
                                @error('coupon_code')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <h3 class="h5 fw-bold mb-3 checkout-section-title">5. Indicaciones para la cocina</h3>
                            <div class="mb-4">
                                <label for="indicaciones" class="form-label">¿Alguna indicación especial? <span class="text-muted">(opcional)</span></label>
                                <textarea class="form-control" id="indicaciones" name="indicaciones" rows="2" maxlength="500" placeholder="Ej. sin ají, llamar al llegar...">{{ old('indicaciones') }}</textarea>
                                <div class="form-text">Hasta 500 caracteres. No incluyas datos de pago ni contraseñas.</div>
                            </div>

                            @auth
                                @if ($restaurante['loyalty_enabled'] && $pointsBalance > 0)
                                    <div class="mb-4 border rounded-4 p-3">
                                        <h3 class="h6 fw-bold">Tus puntos de fidelidad</h3>
                                        <p class="small text-muted">Saldo: {{ $pointsBalance }} puntos. Canjea {{ $restaurante['loyalty_redeem_points'] }} por S/ {{ number_format($restaurante['loyalty_redeem_amount'], 2) }}.</p>
                                        <label for="points_to_redeem" class="form-label">Puntos a canjear</label>
                                        <input class="form-control" type="number" id="points_to_redeem" name="points_to_redeem" min="0" max="{{ $pointsBalance }}" step="{{ $restaurante['loyalty_redeem_points'] }}" value="{{ old('points_to_redeem', 0) }}">
                                        @error('points_to_redeem')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                @endif
                            @else
                                @if ($restaurante['loyalty_enabled'])
                                    <p class="small text-muted">Inicia sesión para acumular o canjear puntos. <a href="{{ route('login') }}">Ingresar</a></p>
                                @endif
                            @endauth

                            <h3 class="h5 fw-bold mb-3 checkout-section-title">6. Método de pago</h3>
                            <div class="form-check border rounded-4 p-3 ps-5 mb-3">
                                <input class="form-check-input" type="radio" name="metodo_pago" id="pago_yape" value="yape" @checked($metodoPago === 'yape') @disabled(! $yapeQrExiste) required>
                                <label class="form-check-label w-100" for="pago_yape">
                                    <strong>Pagar con Yape</strong>
                                    <span class="d-block small text-muted">Escanea el QR y adjunta una captura del comprobante. El pago quedará pendiente hasta que lo verifique el restaurante.</span>
                                </label>
                            </div>
                            @if (! $yapeQrExiste)
                                <div class="alert alert-warning">
                                    El pago con Yape está temporalmente deshabilitado porque falta publicar el QR oficial del restaurante. Selecciona efectivo; el administrador puede configurar el QR desde el servidor.
                                </div>
                            @endif
                            <div class="form-check border rounded-4 p-3 ps-5 mb-3">
                                <input class="form-check-input" type="radio" name="metodo_pago" id="pago_efectivo" value="efectivo" @checked($metodoPago === 'efectivo')>
                                <label class="form-check-label w-100" for="pago_efectivo">
                                    <strong>Pago en efectivo</strong>
                                    <span class="d-block small text-muted">Paga al recibir tu pedido o al recogerlo en el restaurante.</span>
                                </label>
                            </div>

                            <section class="card border mb-4" aria-labelledby="yapeInstructions">
                                <div class="card-body p-3 p-md-4">
                                    <h4 id="yapeInstructions" class="h6 fw-bold">Pago por Yape</h4>
                                    @if ($yapeQrExiste)
                                        <img
                                            src="{{ $yapeQrUrl }}"
                                            alt="Código QR de Yape del restaurante"
                                            class="img-fluid rounded-3 d-block mx-auto mb-3"
                                            style="width: min(100%, 280px);"
                                            loading="lazy">
                                    @else
                                        <p class="small text-muted mb-0">Cuando el administrador publique el QR oficial, aparecerá aquí la imagen y se habilitará esta forma de pago.</p>
                                    @endif
                                    @if ($restaurante['yape_recipient'] || $restaurante['yape_phone'])
                                        <p class="mb-2 text-center">
                                            @if ($restaurante['yape_recipient'])
                                                Titular: <strong>{{ $restaurante['yape_recipient'] }}</strong>
                                            @endif
                                            @if ($restaurante['yape_phone'])
                                                <br>Yape: <strong>{{ $restaurante['yape_phone'] }}</strong>
                                            @endif
                                        </p>
                                    @endif
                                    <p class="small text-muted">Confirma en Yape el nombre del destinatario antes de pagar. El QR es estático; ingresa el monto exacto de <strong>S/ {{ number_format($total, 2) }}</strong> y considera el delivery si corresponde.</p>
                                    <label for="yape_comprobante" class="form-label fw-semibold">Comprobante (opcional; puedes enviarlo después)</label>
                                    <input
                                        type="file"
                                        class="form-control"
                                        id="yape_comprobante"
                                        name="yape_comprobante"
                                        accept="image/jpeg,image/png,.jpg,.jpeg,.png"
                                        aria-describedby="comprobanteHelp">
                                    <div id="comprobanteHelp" class="form-text">Solo imagen JPG o PNG, máximo 5 MB y 5000 × 5000 píxeles. El archivo se guarda de forma privada y solo lo revisa el administrador.</div>
                                    @error('yape_comprobante')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </section>

                            <aside class="checkout-privacy-note mb-3" aria-label="Uso de tus datos">
                                <strong>Uso de tus datos</strong>
                                <p class="mb-0">Usaremos tu nombre y teléfono para coordinar el pedido. Si eliges delivery, usamos la dirección y ubicación para calcular la tarifa y realizar la entrega. El comprobante de Yape se guarda de forma privada y lo revisa el administrador.</p>
                            </aside>

                            <button type="submit" class="btn btn-primary btn-lg w-100 mt-2">Confirmar pedido</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 order-1 order-lg-2">
                <div class="card border-0 shadow-sm summary-box">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3">Resumen del pedido</h3>
                        @foreach ($carrito as $item)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span>{{ $item['nombre'] }}
                                    @foreach ($item['options'] ?? [] as $opcion)
                                        <small class="d-block text-muted">{{ $opcion['name'] }}</small>
                                    @endforeach
                                    <small class="text-muted">x{{ $item['cantidad'] }}</small>
                                </span>
                                <strong>S/ {{ number_format(($item['precio'] + ($item['option_amount'] ?? 0)) * $item['cantidad'], 2) }}</strong>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-between mt-3">
                            <span>Subtotal</span><strong>S/ {{ number_format($total, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>Delivery estimado</span><strong id="deliveryEstimate">{{ $deliveryHabilitado ? 'Ingresa tu ubicación' : 'S/ 0.00' }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center fw-bold fs-5">
                            <span>Total estimado</span>
                            <span class="text-primary" id="totalEstimate">S/ {{ number_format($total, 2) }}</span>
                        </div>
                        <p class="small text-muted mt-3 mb-0">El delivery se estima por distancia en línea recta; la ruta por calles puede ser más larga.</p>
                    </div>
                </div>
                <div class="alert alert-info mt-3">
                    ¿Quieres visitar el local? <a class="alert-link" href="{{ route('ubicacion') }}">Consulta aquí nuestra ubicación.</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const deliveryEnabled = @json($deliveryHabilitado);
            const ratePerKm = @json((float) $restaurante['delivery_rate_per_km']);
            const maxDeliveryKm = @json($restaurante['max_delivery_km']);
            const subtotal = @json((float) $total);
            const restaurantLatitude = @json($restaurante['latitude']);
            const restaurantLongitude = @json($restaurante['longitude']);
            const deliveryFields = document.getElementById('deliveryFields');
            const deliveryOption = document.getElementById('tipo_delivery');
            const pickupOption = document.getElementById('tipo_recojo');
            const latitudeInput = document.getElementById('delivery_latitude');
            const longitudeInput = document.getElementById('delivery_longitude');
            const addressInput = document.getElementById('direccion');
            const zoneSelect = document.getElementById('delivery_zone_id');
            const feeDisplay = document.getElementById('deliveryEstimate');
            const totalDisplay = document.getElementById('totalEstimate');
            const status = document.getElementById('locationStatus');
            const gpsButton = document.getElementById('getLocation');
            const manualLocation = document.getElementById('manualLocation');
            const checkoutForm = document.getElementById('checkoutForm');

            const updateEstimate = () => {
                const isDelivery = deliveryEnabled && deliveryOption.checked;
                deliveryFields.hidden = !isDelivery;
                addressInput.required = isDelivery;
                latitudeInput.required = isDelivery && manualLocation.open;
                longitudeInput.required = isDelivery && manualLocation.open;
                if (zoneSelect) zoneSelect.required = isDelivery;

                if (!isDelivery) {
                    if (zoneSelect) zoneSelect.required = false;
                    feeDisplay.textContent = 'S/ 0.00';
                    totalDisplay.textContent = `S/ ${subtotal.toFixed(2)}`;
                    return;
                }

                const latitude = Number(latitudeInput.value);
                const longitude = Number(longitudeInput.value);
                if (!latitudeInput.value || !longitudeInput.value
                    || !Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                    feeDisplay.textContent = 'Ingresa tu ubicación';
                    totalDisplay.textContent = `S/ ${subtotal.toFixed(2)}`;
                    return;
                }

                const radians = degrees => degrees * Math.PI / 180;
                const latitudeDelta = radians(Number(restaurantLatitude) - latitude);
                const longitudeDelta = radians(Number(restaurantLongitude) - longitude);
                const haversine = Math.sin(latitudeDelta / 2) ** 2
                    + Math.cos(radians(latitude)) * Math.cos(radians(Number(restaurantLatitude)))
                    * Math.sin(longitudeDelta / 2) ** 2;
                const distance = 6371.0088 * 2 * Math.atan2(Math.sqrt(haversine), Math.sqrt(1 - haversine));
                const selectedZone = zoneSelect?.selectedOptions[0];
                const zoneLimit = selectedZone?.dataset.maxKm ? Number(selectedZone.dataset.maxKm) : maxDeliveryKm;
                if (zoneLimit !== null && zoneLimit !== '' && distance > Number(zoneLimit)) {
                    feeDisplay.textContent = `Fuera de zona · máximo ${Number(zoneLimit).toFixed(1)} km`;
                    totalDisplay.textContent = 'No disponible para esta ubicación';
                    return;
                }
                const fee = zoneSelect?.value
                    ? Number(selectedZone.dataset.fee)
                    : Math.round(distance * ratePerKm * 100) / 100;

                feeDisplay.textContent = `${distance.toFixed(2)} km · S/ ${fee.toFixed(2)}${zoneSelect?.value ? ` (${selectedZone.textContent.split('·')[0].trim()})` : ''}`;
                totalDisplay.textContent = `S/ ${(subtotal + fee).toFixed(2)}`;
            };

            document.querySelectorAll('input[name="tipo_entrega"]').forEach(option => {
                option.addEventListener('change', updateEstimate);
            });
            manualLocation.addEventListener('toggle', updateEstimate);
            latitudeInput.addEventListener('input', updateEstimate);
            longitudeInput.addEventListener('input', updateEstimate);
            zoneSelect?.addEventListener('change', updateEstimate);
            updateEstimate();

            checkoutForm.addEventListener('submit', event => {
                const hasCoordinates = latitudeInput.value.trim() !== '' && longitudeInput.value.trim() !== '';
                if (deliveryEnabled && deliveryOption.checked && !hasCoordinates) {
                    event.preventDefault();
                    manualLocation.open = true;
                    updateEstimate();
                    status.textContent = 'Para calcular el delivery, detecta tu ubicación o ingresa las coordenadas.';
                    latitudeInput.focus();
                }
            });

            gpsButton.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    manualLocation.open = true;
                    updateEstimate();
                    status.textContent = 'Este navegador no ofrece GPS. Ingresa las coordenadas manualmente.';
                    latitudeInput.focus();
                    return;
                }

                gpsButton.disabled = true;
                status.textContent = 'Buscando tu ubicación...';
                navigator.geolocation.getCurrentPosition(
                    position => {
                        latitudeInput.value = position.coords.latitude.toFixed(7);
                        longitudeInput.value = position.coords.longitude.toFixed(7);
                        status.textContent = 'Ubicación detectada. Revisa la dirección y el costo estimado.';
                        gpsButton.disabled = false;
                        updateEstimate();
                    },
                    error => {
                        manualLocation.open = true;
                        updateEstimate();
                        const message = error.code === 1
                            ? 'No se autorizó el GPS. Puedes permitirlo en el navegador o ingresar las coordenadas.'
                            : error.code === 3
                                ? 'La búsqueda de GPS tardó demasiado. Intenta de nuevo o ingresa las coordenadas.'
                                : 'No se pudo detectar tu ubicación. Intenta de nuevo o ingresa las coordenadas.';
                        status.textContent = message;
                        gpsButton.disabled = false;
                        latitudeInput.focus();
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
                );
            });
        })();
    </script>
@endpush
