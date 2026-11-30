@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">GESTIÓN DEL LOCAL</span>
                <h1 class="section-title mb-1">Configuración del restaurante</h1>
                <p class="text-muted mb-0">Administra los datos de contacto, ubicación, delivery y pagos sin editar .env.</p>
            </div>
        </header>

        <form action="{{ route('admin.configuracion.update') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm summary-box">
            @csrf
            @method('PUT')
            <div class="card-body p-3 p-lg-4">
                <h3 class="h5 fw-bold">Contacto y ubicación</h3>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="whatsapp_number" class="form-label">WhatsApp con código de país</label>
                        <input type="tel" class="form-control" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" placeholder="+51 987 654 321">
                        <div class="form-text">Se normaliza a dígitos y se usa en los enlaces de contacto.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="address" class="form-label">Dirección del restaurante</label>
                        <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $settings['address'] ?? '') }}" maxlength="255">
                    </div>
                    <div class="col-md-4">
                        <label for="latitude" class="form-label">Latitud</label>
                        <input type="number" step="any" min="-90" max="90" class="form-control" id="latitude" name="latitude" value="{{ old('latitude', $settings['latitude'] ?? '') }}" inputmode="decimal">
                    </div>
                    <div class="col-md-4">
                        <label for="longitude" class="form-label">Longitud</label>
                        <input type="number" step="any" min="-180" max="180" class="form-control" id="longitude" name="longitude" value="{{ old('longitude', $settings['longitude'] ?? '') }}" inputmode="decimal">
                    </div>
                    <div class="col-md-4">
                        <label for="delivery_rate_per_km" class="form-label">Tarifa por km (S/)</label>
                        <input type="number" step="0.01" min="0" max="9999.99" class="form-control" id="delivery_rate_per_km" name="delivery_rate_per_km" value="{{ old('delivery_rate_per_km', $settings['delivery_rate_per_km'] ?? 0) }}" required>
                    </div>
                    <p class="small text-muted mb-0">El delivery se habilita solo cuando guardes latitud y longitud. Debes ingresarlas juntas.</p>
                </div>

                <hr>
                <h3 class="h5 fw-bold">Atención y pedidos</h3>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input type="hidden" name="accepting_orders" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="accepting_orders" name="accepting_orders" value="1" @checked(old('accepting_orders', $settings['accepting_orders'] ?? true))>
                            <label class="form-check-label fw-semibold" for="accepting_orders">Recibir pedidos inmediatos</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input type="hidden" name="allow_scheduled_orders" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="allow_scheduled_orders" name="allow_scheduled_orders" value="1" @checked(old('allow_scheduled_orders', $settings['allow_scheduled_orders'] ?? true))>
                            <label class="form-check-label fw-semibold" for="allow_scheduled_orders">Permitir pedidos programados</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="estimated_prep_minutes" class="form-label">Preparación estimada (minutos)</label>
                        <input type="number" min="5" max="240" class="form-control" id="estimated_prep_minutes" name="estimated_prep_minutes" value="{{ old('estimated_prep_minutes', $settings['estimated_prep_minutes'] ?? 30) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="max_delivery_km" class="form-label">Radio máximo de delivery (km)</label>
                        <input type="number" step="0.1" min="0.1" max="500" class="form-control" id="max_delivery_km" name="max_delivery_km" value="{{ old('max_delivery_km', $settings['max_delivery_km'] ?? '') }}" placeholder="Vacío = sin límite">
                    </div>
                    <p class="small text-muted mb-0">La pausa es manual. Si se pausa la atención y se permiten pedidos programados, el cliente deberá elegir fecha y hora.</p>
                    <div class="col-12">
                        <a href="{{ route('admin.promociones') }}" class="btn btn-outline-primary">Administrar promociones y cupones</a>
                        <a href="{{ route('admin.delivery-zones') }}" class="btn btn-outline-primary">Zonas de delivery</a>
                    </div>
                </div>

                <hr>
                <h3 class="h5 fw-bold">Horario semanal</h3>
                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="opening_hours_enabled" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="opening_hours_enabled" name="opening_hours_enabled" value="1" @checked(old('opening_hours_enabled', $settings['opening_hours_enabled'] ?? false))>
                    <label class="form-check-label fw-semibold" for="opening_hours_enabled">Aplicar horario automático de atención</label>
                </div>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead><tr><th>Día</th><th>Abierto</th><th>Desde</th><th>Hasta</th></tr></thead>
                        <tbody>
                            @foreach (['mon' => 'Lunes', 'tue' => 'Martes', 'wed' => 'Miércoles', 'thu' => 'Jueves', 'fri' => 'Viernes', 'sat' => 'Sábado', 'sun' => 'Domingo'] as $day => $dayLabel)
                                @php $hours = old("opening_hours.$day", $settings['opening_hours'][$day] ?? []); @endphp
                                <tr>
                                    <td>{{ $dayLabel }}</td>
                                    <td>
                                        <input type="hidden" name="opening_hours[{{ $day }}][enabled]" value="0">
                                        <input class="form-check-input" type="checkbox" name="opening_hours[{{ $day }}][enabled]" value="1" aria-label="{{ $dayLabel }} abierto" @checked($hours['enabled'] ?? false)>
                                    </td>
                                    <td><input class="form-control" type="time" name="opening_hours[{{ $day }}][opens]" value="{{ $hours['opens'] ?? '09:00' }}"></td>
                                    <td><input class="form-control" type="time" name="opening_hours[{{ $day }}][closes]" value="{{ $hours['closes'] ?? '21:00' }}"></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p class="small text-muted">La hora de cierre debe ser posterior a la apertura. Para cierres nocturnos que cruzan medianoche, define dos tramos en días consecutivos.</p>
                </div>

                <hr>
                <h3 class="h5 fw-bold">Programa de puntos</h3>
                <div class="row g-3 mb-4">
                    <div class="col-12 form-check form-switch ms-2">
                        <input type="hidden" name="loyalty_enabled" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="loyalty_enabled" name="loyalty_enabled" value="1" @checked(old('loyalty_enabled', $settings['loyalty_enabled'] ?? true))>
                        <label class="form-check-label fw-semibold" for="loyalty_enabled">Habilitar puntos para clientes con cuenta</label>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="loyalty_points_per_amount">Puntos ganados</label>
                        <input class="form-control" type="number" min="1" max="1000" name="loyalty_points_per_amount" id="loyalty_points_per_amount" value="{{ old('loyalty_points_per_amount', $settings['loyalty_points_per_amount'] ?? 1) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="loyalty_amount_step">Por cada S/</label>
                        <input class="form-control" type="number" min="0.01" step="0.01" max="10000" name="loyalty_amount_step" id="loyalty_amount_step" value="{{ old('loyalty_amount_step', $settings['loyalty_amount_step'] ?? 10) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="loyalty_redeem_points">Puntos para canje</label>
                        <input class="form-control" type="number" min="1" max="100000" name="loyalty_redeem_points" id="loyalty_redeem_points" value="{{ old('loyalty_redeem_points', $settings['loyalty_redeem_points'] ?? 100) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="loyalty_redeem_amount">Descuento (S/)</label>
                        <input class="form-control" type="number" min="0.01" step="0.01" max="10000" name="loyalty_redeem_amount" id="loyalty_redeem_amount" value="{{ old('loyalty_redeem_amount', $settings['loyalty_redeem_amount'] ?? 10) }}" required>
                    </div>
                    <p class="small text-muted">Los puntos se acumulan después de entregar un pedido pagado. Para evitar suplantaciones, solo participan clientes con sesión iniciada.</p>
                </div>

                <hr>
                <h3 class="h5 fw-bold">Cuenta receptora de Yape</h3>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="yape_recipient" class="form-label">Nombre del titular que muestra Yape</label>
                        <input type="text" class="form-control" id="yape_recipient" name="yape_recipient" value="{{ old('yape_recipient', $settings['yape_recipient'] ?? '') }}" maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label for="yape_phone" class="form-label">Número asociado a Yape</label>
                        <input type="tel" class="form-control" id="yape_phone" name="yape_phone" value="{{ old('yape_phone', $settings['yape_phone'] ?? '') }}" maxlength="25">
                    </div>
                    <div class="col-12">
                        <label for="yape_qr" class="form-label">Código QR estático real del negocio</label>
                        <input type="file" class="form-control" id="yape_qr" name="yape_qr" accept="image/jpeg,image/png,.jpg,.jpeg,.png">
                        <div class="form-text">Solo JPG o PNG, máximo 5 MB y 5000 × 5000 píxeles. Se publica para que los clientes puedan escanearlo.</div>
                    </div>
                    @if (! empty($settings['yape_qr_image']))
                        @php
                            $qrPath = $settings['yape_qr_image'];
                            $qrUrl = str_starts_with($qrPath, 'images/yape/')
                                ? \Illuminate\Support\Facades\Storage::disk('public')->url($qrPath)
                                : asset($qrPath);
                        @endphp
                        <div class="col-12">
                            <img src="{{ $qrUrl }}" alt="QR de Yape configurado" class="img-fluid rounded border" style="max-width: 240px;">
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="remove_yape_qr" name="remove_yape_qr" value="1">
                                <label class="form-check-label" for="remove_yape_qr">Quitar el QR actual y deshabilitar Yape</label>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="alert alert-warning">
                    Haz primero un pago de prueba. Confirma en tu propia cuenta de Yape que el QR, titular y monto sean correctos. La revisión de comprobantes sigue siendo manual.
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Guardar configuración</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Volver al panel</a>
                </div>
            </div>
        </form>
    </div>
@endsection
