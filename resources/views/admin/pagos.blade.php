@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">REVISIÓN MANUAL</span>
                <h1 class="section-title mb-1">Verificación de pagos Yape</h1>
                <p class="text-muted mb-0">Revisa el comprobante y confirma el pago antes de preparar el pedido.</p>
            </div>
            <a href="{{ route('admin.pedidos') }}" class="btn btn-outline-secondary">Ver todos los pedidos</a>
        </header>

        @forelse ($pedidos as $pedido)
            <article class="card border-0 shadow-sm summary-box mb-4">
                <div class="card-body p-3 p-lg-4">
                    <div class="row g-4 align-items-start">
                        <div class="col-lg-7">
                            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                <div>
                                    <span class="small text-muted">Pedido #{{ $pedido->id }}</span>
                                    <h3 class="h5 fw-bold mb-1">{{ $pedido->cliente }}</h3>
                                    <p class="text-muted mb-2">
                                        {{ $pedido->created_at->format('d/m/Y H:i') }} ·
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $pedido->telefono) }}">{{ $pedido->telefono }}</a>
                                    </p>
                                </div>
                                <span class="badge {{ $pedido->estado_pago === 'rechazado' ? 'text-bg-danger' : 'text-bg-warning' }}">
                                    {{ $pedido->estado_pago === 'rechazado' ? 'Comprobante rechazado' : 'Pendiente de revisión' }}
                                </span>
                            </div>

                            <ul class="mb-3">
                                @foreach ($pedido->items as $item)
                                    <li>{{ $item->cantidad }} × {{ $item->plato?->nombre ?? 'Plato retirado del catálogo' }}</li>
                                @endforeach
                            </ul>

                            <p class="mb-1"><strong>Total que se debe verificar:</strong> S/ {{ number_format($pedido->total, 2) }}</p>
                            <p class="mb-0"><strong>Entrega:</strong> {{ $pedido->tipo_entrega === 'recojo' ? 'Recojo' : 'Delivery' }}</p>
                        </div>

                        <div class="col-lg-5">
                            @if ($pedido->yape_comprobante)
                                <a href="{{ route('admin.pagos.comprobante', $pedido) }}" target="_blank" rel="noopener noreferrer">
                                    <img
                                        src="{{ route('admin.pagos.comprobante', $pedido) }}"
                                        alt="Comprobante del pedido {{ $pedido->id }}"
                                        class="img-fluid rounded-3 border d-block mx-auto"
                                        style="max-height: 360px;"
                                        loading="lazy">
                                </a>
                            @else
                                <div class="alert alert-warning mb-3">El cliente todavía no adjuntó el comprobante.</div>
                            @endif

                            <div class="d-flex gap-2 mt-3">
                                @if ($pedido->yape_comprobante && $pedido->estado_pago !== 'rechazado')
                                    <form action="{{ route('admin.pagos.verificar', $pedido) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        <input type="hidden" name="estado_pago" value="verificado">
                                        <button type="submit" class="btn btn-success w-100">Marcar pagado</button>
                                    </form>
                                @endif
                                @if ($pedido->estado_pago !== 'rechazado')
                                    <form action="{{ route('admin.pagos.verificar', $pedido) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        <input type="hidden" name="estado_pago" value="rechazado">
                                        <button type="submit" class="btn btn-outline-danger w-100">Rechazar</button>
                                    </form>
                                @endif
                            </div>
                            <a href="{{ route('admin.pedidos.show', $pedido) }}" class="btn btn-outline-secondary w-100 mt-2">Ver pedido completo</a>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="alert alert-success">No hay pagos Yape pendientes de revisar.</div>
        @endforelse

        <div class="d-flex justify-content-center mt-4">
            {{ $pedidos->links() }}
        </div>
    </div>
@endsection
