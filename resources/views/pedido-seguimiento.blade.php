@extends('layout')

@section('content')
    <main class="container py-5">
        <section class="card border-0 shadow-sm summary-box mx-auto" style="max-width: 760px;">
            <div class="card-body p-4 p-lg-5">
                <p class="text-muted mb-1">Seguimiento del pedido</p>
                <h1 class="h2 fw-bold">Pedido #{{ $pedido->id }}</h1>
                <p class="text-muted">Última actualización: {{ $pedido->updated_at->format('d/m/Y H:i') }}</p>

                @php
                    $etiquetasEstado = [
                        'pendiente' => 'Pedido recibido',
                        'preparando' => 'En preparación',
                        'entregado' => 'Listo / entregado',
                        'cancelado' => 'Cancelado',
                    ];
                @endphp

                <div class="alert {{ $pedido->estado === 'cancelado' ? 'alert-danger' : 'alert-success' }}">
                    <strong>Estado actual:</strong> {{ $etiquetasEstado[$pedido->estado] ?? ucfirst($pedido->estado) }}
                    @if ($pedido->scheduled_for)
                        <br><strong>Programado para:</strong> {{ $pedido->scheduled_for->format('d/m/Y H:i') }}
                    @endif
                </div>

                <h2 class="h5 fw-bold mt-4">Resumen</h2>
                <ul class="list-group list-group-flush mb-3">
                    @foreach ($pedido->items as $item)
                        <li class="list-group-item px-0">{{ $item->cantidad }} × {{ $item->plato?->nombre ?? 'Plato retirado del menú' }}
                            @foreach ($item->selected_options ?? [] as $option)
                                <small class="d-block text-muted">{{ $option['name'] ?? '' }}</small>
                            @endforeach
                        </li>
                    @endforeach
                </ul>
                <p class="mb-2"><strong>Modalidad:</strong> {{ $pedido->tipo_entrega === 'recojo' ? 'Recojo en el restaurante' : 'Delivery' }}</p>
                <p class="mb-2"><strong>Pago:</strong> {{ $pedido->metodo_pago === 'yape' ? 'Yape · ' . ucfirst($pedido->estado_pago) : 'Efectivo' }}</p>
                <p class="fs-5 fw-bold">Total: S/ {{ number_format($pedido->total, 2) }}</p>
                <p class="small text-muted">Por seguridad, este enlace muestra solo el estado y resumen; no compartas el enlace con otras personas.</p>
                <a href="{{ route('pedido.seguimiento', ['pedido' => $pedido, 'token' => $pedido->tracking_token]) }}" class="btn btn-primary">Actualizar estado</a>
                <a href="{{ route('menu') }}" class="btn btn-outline-secondary ms-2">Volver al menú</a>
            </div>
        </section>
    </main>
@endsection
