@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">DETALLE DEL PEDIDO</span>
                <h1 class="section-title mb-1">Pedido #{{ $pedido->id }}</h1>
                <p class="text-muted mb-0">Recibido el {{ $pedido->created_at->format('d/m/Y \a \l\a\s H:i') }}</p>
            </div>
            <a href="{{ route('admin.pedidos') }}" class="btn btn-outline-secondary">Volver al historial</a>
        </header>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm summary-box">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3">Productos solicitados</h3>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr><th>Plato</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($pedido->items as $item)
                                        <tr>
                                            <td>{{ $item->plato?->nombre ?? 'Plato retirado del catálogo' }}
                                                @foreach ($item->selected_options ?? [] as $option)
                                                    <small class="d-block text-muted">{{ $option['group_name'] ?? 'Opción' }}: {{ $option['name'] ?? '' }}
                                                        @if ((float) ($option['price_delta'] ?? 0) !== 0)
                                                            ({{ (float) $option['price_delta'] > 0 ? '+' : '' }} S/ {{ number_format($option['price_delta'], 2) }})
                                                        @endif
                                                    </small>
                                                @endforeach
                                            </td>
                                            <td>S/ {{ number_format($item->precio + (float) $item->option_amount, 2) }}</td>
                                            <td>{{ $item->cantidad }}</td>
                                            <td>S/ {{ number_format(($item->precio + (float) $item->option_amount) * $item->cantidad, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr><th colspan="3" class="text-end">Subtotal</th><th>S/ {{ number_format($pedido->subtotal, 2) }}</th></tr>
                                    @if ((float) $pedido->discount_amount > 0)
                                        <tr><th colspan="3" class="text-end">Descuento {{ $pedido->coupon_code ? '(' . $pedido->coupon_code . ')' : '' }}</th><th>- S/ {{ number_format($pedido->discount_amount, 2) }}</th></tr>
                                    @endif
                                    @if ((float) $pedido->points_discount_amount > 0)
                                        <tr><th colspan="3" class="text-end">Descuento por puntos</th><th>- S/ {{ number_format($pedido->points_discount_amount, 2) }}</th></tr>
                                    @endif
                                    <tr><th colspan="3" class="text-end">Delivery</th><th>S/ {{ number_format($pedido->delivery_fee, 2) }}</th></tr>
                                    <tr><th colspan="3" class="text-end">Total</th><th>S/ {{ number_format($pedido->total, 2) }}</th></tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm summary-box mb-4">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3">Datos del cliente</h3>
                        <p class="mb-2"><strong>Nombre:</strong> {{ $pedido->cliente }}</p>
                        <p class="mb-2"><strong>Teléfono:</strong> <a href="tel:{{ $pedido->telefono }}">{{ $pedido->telefono }}</a></p>
                        <p class="mb-2"><strong>Modalidad:</strong> {{ $pedido->tipo_entrega === 'recojo' ? 'Recojo en el restaurante' : 'Delivery' }}</p>
                        <p class="mb-2"><strong>Dirección:</strong><br>{{ $pedido->direccion }}</p>
                        @if ($pedido->indicaciones)
                            <div class="alert alert-light border">
                                <strong>Indicaciones del cliente</strong><br>{{ $pedido->indicaciones }}
                            </div>
                        @endif
                        <hr>
                        <p class="mb-2"><strong>Método de pago:</strong> {{ $pedido->metodo_pago === 'yape' ? 'Yape' : 'Efectivo' }}</p>
                        @if ($pedido->metodo_pago === 'yape')
                            <p class="mb-2"><strong>Estado del pago:</strong> {{ ucfirst($pedido->estado_pago) }}</p>
                            @if ($pedido->fecha_pago)
                                <p class="mb-2"><strong>Verificado el:</strong> {{ $pedido->fecha_pago->format('d/m/Y H:i') }}</p>
                            @endif
                            @if ($pedido->yape_comprobante)
                                <a href="{{ route('admin.pagos.comprobante', $pedido) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary">
                                    Ver comprobante de Yape
                                </a>
                            @endif
                        @endif
                        @if ($pedido->tipo_entrega === 'delivery')
                            @if ($pedido->delivery_zone_name)
                                <p class="mb-2"><strong>Zona:</strong> {{ $pedido->delivery_zone_name }}</p>
                            @endif
                            <p class="mb-2"><strong>Distancia estimada:</strong> {{ number_format($pedido->delivery_km, 2) }} km</p>
                            <p class="mb-2"><strong>Tarifa delivery:</strong> S/ {{ number_format($pedido->delivery_fee, 2) }}</p>
                            @if ($pedido->delivery_latitude !== null && $pedido->delivery_longitude !== null)
                                <p class="mb-1"><strong>Coordenadas del delivery:</strong></p>
                                <code class="delivery-coordinate-values">{{ $pedido->delivery_latitude }}, {{ $pedido->delivery_longitude }}</code>
                                <p class="small text-muted mt-2 mb-0">Copia las coordenadas en la aplicación de mapas que prefieras.</p>
                            @endif
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm summary-box">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3">Actualizar estado</h3>
                        <form action="{{ route('admin.estado', $pedido) }}" method="POST">
                            @csrf
                            <label for="estado" class="form-label">Estado del pedido</label>
                            <select name="estado" id="estado" class="form-select mb-3">
                                <option value="pendiente" @selected($pedido->estado === 'pendiente')>Pendiente</option>
                                <option value="preparando" @selected($pedido->estado === 'preparando')>Preparando</option>
                                <option value="entregado" @selected($pedido->estado === 'entregado')>Entregado</option>
                                <option value="cancelado" @selected($pedido->estado === 'cancelado')>Cancelado</option>
                            </select>
                            <button class="btn btn-primary w-100" type="submit">Guardar estado</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
