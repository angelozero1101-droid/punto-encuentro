@extends('layout')

@section('content')
    <div class="container py-5">
        <div class="card border-0 shadow-sm summary-box mx-auto" style="max-width: 760px;">
            <div class="card-body p-4 p-lg-5 text-center">
                <div class="mb-3">
                    <span class="badge bg-success-subtle text-success fs-5 px-4 py-2">✅ Pedido enviado</span>
                </div>

                <h2 class="mb-3 fw-bold">Gracias por tu compra, {{ $pedido->cliente }}</h2>
                <p class="fs-5 text-muted mb-4">Tu número de pedido es <strong>#{{ $pedido->id }}</strong></p>

                <div class="alert alert-light border mb-4">
                    <strong>Estado:</strong> {{ ucfirst($pedido->estado) }}<br>
                    <strong>Modalidad:</strong> {{ $pedido->tipo_entrega === 'recojo' ? 'Recojo en el restaurante' : 'Delivery' }}<br>
                    @if ($pedido->tipo_entrega === 'delivery')
                        <strong>Dirección:</strong> {{ $pedido->direccion }}<br>
                        <strong>Delivery:</strong> {{ number_format($pedido->delivery_km, 2) }} km · S/ {{ number_format($pedido->delivery_fee, 2) }}<br>
                    @endif
                    <strong>Total:</strong> S/ {{ number_format($pedido->total, 2) }} · Nuestro equipo lo está preparando.
                    @if ((float) $pedido->discount_amount > 0 || (float) $pedido->points_discount_amount > 0)
                        <br><strong>Descuento aplicado:</strong> S/ {{ number_format((float) $pedido->discount_amount + (float) $pedido->points_discount_amount, 2) }}
                    @endif
                    @if ($pedido->scheduled_for)
                        <br><strong>Fecha programada:</strong> {{ $pedido->scheduled_for->format('d/m/Y H:i') }}
                    @endif
                    @unless ($pedido->scheduled_for)
                        <br><strong>Tiempo estimado de preparación:</strong> {{ $estimatedPrepMinutes }} minutos aproximadamente.
                    @endunless
                    @if ($pedido->indicaciones)
                        <br><strong>Indicaciones:</strong> {{ $pedido->indicaciones }}
                    @endif
                </div>

                @if ($pedido->metodo_pago === 'yape')
                    <div class="alert {{ $pedido->estado_pago === 'verificado' ? 'alert-success' : 'alert-warning' }} text-start">
                        <strong>Pago por Yape:</strong>
                        @if ($pedido->estado_pago === 'verificado')
                            verificado por el restaurante.
                        @elseif ($pedido->estado_pago === 'rechazado')
                            el comprobante requiere corrección. Envía una imagen legible y confirma que el monto sea exacto.
                        @elseif ($pedido->yape_comprobante)
                            comprobante recibido; está pendiente de revisión.
                        @else
                            falta enviar el comprobante para que el restaurante pueda revisar el pago.
                        @endif
                    </div>

                    @if ($comprobanteUrl && $pedido->estado_pago !== 'verificado')
                        <form action="{{ $comprobanteUrl }}" method="POST" enctype="multipart/form-data" class="text-start border rounded-4 p-3 p-md-4 mb-4">
                            @csrf
                            <label for="yape_comprobante" class="form-label fw-semibold">
                                {{ $pedido->yape_comprobante ? 'Reemplazar comprobante' : 'Subir comprobante de Yape' }}
                            </label>
                            <input
                                type="file"
                                class="form-control"
                                id="yape_comprobante"
                                name="yape_comprobante"
                                accept="image/jpeg,image/png,.jpg,.jpeg,.png"
                                required>
                            <div class="form-text mb-3">JPG o PNG, máximo 5 MB. Este enlace personal vence en 24 horas.</div>
                            @error('yape_comprobante')
                                <div class="text-danger small mb-3">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-primary">Enviar comprobante</button>
                        </form>
                    @endif
                @endif

                @if ($trackingUrl)
                    <div class="alert alert-primary text-start">
                        Guarda este enlace para consultar el estado de tu pedido:
                        <a class="alert-link d-block text-break" href="{{ $trackingUrl }}">Ver seguimiento del pedido #{{ $pedido->id }}</a>
                    </div>
                @endif

                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    @if ($whatsapp)
                        <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg">📱 Confirmar por WhatsApp</a>
                    @else
                        <p class="text-muted w-100 mb-0">Para habilitar la confirmación por WhatsApp, configura RESTAURANT_WHATSAPP_NUMBER en el archivo .env.</p>
                    @endif
                    <a href="{{ route('menu') }}" class="btn btn-primary btn-lg">Volver al menú</a>
                </div>
            </div>
        </div>
    </div>
@endsection
