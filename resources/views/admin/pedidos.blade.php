@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">OPERACIÓN DIARIA</span>
                <h1 class="section-title mb-1">Historial de pedidos</h1>
                <p class="text-muted mb-0">Busca clientes, filtra por estado y revisa pedidos anteriores.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Volver al panel</a>
        </header>

        <nav class="d-flex flex-wrap gap-2 mb-3" aria-label="Filtros rápidos de pedidos">
            @foreach (['pendiente' => 'Nuevos y pendientes', 'preparando' => 'En preparación', 'entregado' => 'Entregados', 'cancelado' => 'Cancelados'] as $estadoRapido => $etiquetaRapida)
                <a
                    href="{{ route('admin.pedidos', array_merge(request()->query(), ['estado' => $estadoRapido])) }}"
                    class="btn btn-sm {{ ($filtros['estado'] ?? '') === $estadoRapido ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $etiquetaRapida }}
                </a>
            @endforeach
            <a href="{{ route('admin.pagos') }}" class="btn btn-sm btn-outline-warning">Pagos Yape por revisar</a>
        </nav>

        <form action="{{ route('admin.pedidos') }}" method="GET" class="card border-0 shadow-sm summary-box mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="buscar" class="form-label fw-semibold">Buscar</label>
                        <input type="search" name="buscar" id="buscar" class="form-control" value="{{ $filtros['buscar'] ?? '' }}" placeholder="Cliente, teléfono o número">
                    </div>
                    <div class="col-md-4">
                        <label for="estado" class="form-label fw-semibold">Estado</label>
                        <select name="estado" id="estado" class="form-select">
                            <option value="">Todos</option>
                            @foreach (['pendiente' => 'Pendiente', 'preparando' => 'Preparando', 'entregado' => 'Entregado', 'cancelado' => 'Cancelado'] as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected(($filtros['estado'] ?? '') === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="estado_pago" class="form-label fw-semibold">Pago</label>
                        <select name="estado_pago" id="estado_pago" class="form-select">
                            <option value="">Todos</option>
                            <option value="pendiente" @selected(($filtros['estado_pago'] ?? '') === 'pendiente')>Yape pendiente</option>
                            <option value="verificado" @selected(($filtros['estado_pago'] ?? '') === 'verificado')>Yape verificado</option>
                            <option value="rechazado" @selected(($filtros['estado_pago'] ?? '') === 'rechazado')>Yape rechazado</option>
                            <option value="no_aplica" @selected(($filtros['estado_pago'] ?? '') === 'no_aplica')>Efectivo</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="desde" class="form-label fw-semibold">Desde</label>
                        <input type="date" name="desde" id="desde" class="form-control" value="{{ $filtros['desde'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label for="hasta" class="form-label fw-semibold">Hasta</label>
                        <input type="date" name="hasta" id="hasta" class="form-control" value="{{ $filtros['hasta'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary flex-grow-1" type="submit">Filtrar</button>
                            <a href="{{ route('admin.pedidos') }}" class="btn btn-outline-secondary">Limpiar</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="table-responsive orders-table-desktop">
            <table class="table table-bordered align-middle bg-white shadow-sm rounded overflow-hidden">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente / Fecha</th>
                        <th>Teléfono</th>
                        <th>Detalle</th>
                        <th>Total</th>
                        <th>Pago</th>
                        <th>Estado / Acción</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pedidos as $pedido)
                        <tr>
                            <td class="fw-semibold">#{{ $pedido->id }}</td>
                            <td>
                                <div>{{ $pedido->cliente }}</div>
                                <small class="text-muted">{{ $pedido->created_at->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>{{ $pedido->telefono }}</td>
                            <td>
                                <span class="badge {{ $pedido->tipo_entrega === 'recojo' ? 'bg-secondary' : 'bg-primary' }}">
                                    {{ $pedido->tipo_entrega === 'recojo' ? 'Recojo' : 'Delivery' }}
                                </span>
                                @foreach ($pedido->items as $item)
                                    <div>{{ $item->cantidad }}x {{ $item->plato?->nombre ?? 'Plato retirado del catálogo' }}</div>
                                @endforeach
                            </td>
                            <td class="fw-semibold">S/ {{ number_format($pedido->total, 2) }}</td>
                            <td>
                                @if ($pedido->metodo_pago === 'yape')
                                    <span class="badge {{ $pedido->estado_pago === 'verificado' ? 'text-bg-success' : ($pedido->estado_pago === 'rechazado' ? 'text-bg-danger' : 'text-bg-warning') }}">
                                        Yape · {{ ucfirst($pedido->estado_pago) }}
                                    </span>
                                @else
                                    <span class="badge text-bg-secondary">Efectivo</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.estado', $pedido) }}" method="POST" class="d-flex align-items-center gap-2">
                                    @csrf
                                    <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Cambiar estado del pedido {{ $pedido->id }}">
                                        <option value="pendiente" @selected($pedido->estado === 'pendiente')>Pendiente</option>
                                        <option value="preparando" @selected($pedido->estado === 'preparando')>Preparando</option>
                                        <option value="entregado" @selected($pedido->estado === 'entregado')>Entregado</option>
                                        <option value="cancelado" @selected($pedido->estado === 'cancelado')>Cancelado</option>
                                    </select>
                                </form>
                            </td>
                            <td><a href="{{ route('admin.pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-primary">Detalle</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No hay pedidos que coincidan con los filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="orders-cards-mobile">
            @forelse ($pedidos as $pedido)
                @php
                    $estadoLabel = [
                        'pendiente' => 'Pendiente',
                        'preparando' => 'Preparando',
                        'entregado' => 'Entregado',
                        'cancelado' => 'Cancelado',
                    ][$pedido->estado] ?? ucfirst($pedido->estado);
                    $estadoClass = [
                        'pendiente' => 'order-status-pending',
                        'preparando' => 'order-status-preparing',
                        'entregado' => 'order-status-delivered',
                        'cancelado' => 'order-status-cancelled',
                    ][$pedido->estado] ?? 'order-status-pending';
                @endphp
                <article class="order-mobile-card">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <span class="small text-muted">Pedido #{{ $pedido->id }}</span>
                            <h3 class="h5 fw-bold mb-1">{{ $pedido->cliente }}</h3>
                            <time class="small text-muted" datetime="{{ $pedido->created_at->toIso8601String() }}">
                                {{ $pedido->created_at->format('d/m/Y H:i') }}
                            </time>
                        </div>
                        <span class="order-status {{ $estadoClass }}">{{ $estadoLabel }}</span>
                    </div>

                    <a class="order-customer-phone mt-3" href="tel:{{ preg_replace('/[^0-9+]/', '', $pedido->telefono) }}">
                        {{ $pedido->telefono }}
                    </a>

                    <div class="d-flex justify-content-between align-items-center gap-2 mt-3">
                        <span class="badge {{ $pedido->tipo_entrega === 'recojo' ? 'bg-secondary' : 'bg-primary' }}">
                            {{ $pedido->tipo_entrega === 'recojo' ? 'Recojo' : 'Delivery' }}
                        </span>
                        <strong class="fs-5">S/ {{ number_format($pedido->total, 2) }}</strong>
                    </div>
                    <div class="mt-2">
                        @if ($pedido->metodo_pago === 'yape')
                            <span class="badge {{ $pedido->estado_pago === 'verificado' ? 'text-bg-success' : ($pedido->estado_pago === 'rechazado' ? 'text-bg-danger' : 'text-bg-warning') }}">
                                Yape · {{ ucfirst($pedido->estado_pago) }}
                            </span>
                        @else
                            <span class="badge text-bg-secondary">Efectivo</span>
                        @endif
                    </div>

                    <ul class="order-mobile-items">
                        @foreach ($pedido->items as $item)
                            <li>{{ $item->cantidad }} × {{ $item->plato?->nombre ?? 'Plato retirado del catálogo' }}</li>
                        @endforeach
                    </ul>

                    <form action="{{ route('admin.estado', $pedido) }}" method="POST" class="mt-3">
                        @csrf
                        <label class="form-label fw-semibold" for="estado-pedido-{{ $pedido->id }}">Estado del pedido</label>
                        <select
                            id="estado-pedido-{{ $pedido->id }}"
                            name="estado"
                            class="form-select"
                            onchange="this.form.submit()"
                            aria-label="Cambiar estado del pedido {{ $pedido->id }}">
                            <option value="pendiente" @selected($pedido->estado === 'pendiente')>Pendiente</option>
                            <option value="preparando" @selected($pedido->estado === 'preparando')>Preparando</option>
                            <option value="entregado" @selected($pedido->estado === 'entregado')>Entregado</option>
                            <option value="cancelado" @selected($pedido->estado === 'cancelado')>Cancelado</option>
                        </select>
                    </form>

                    <a href="{{ route('admin.pedidos.show', $pedido) }}" class="btn btn-outline-primary w-100 mt-3">
                        Ver pedido y dirección
                    </a>
                </article>
            @empty
                <div class="order-mobile-empty">No hay pedidos que coincidan con los filtros.</div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $pedidos->links() }}
        </div>
    </div>
@endsection
