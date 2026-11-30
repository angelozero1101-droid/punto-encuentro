@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">ANÁLISIS</span>
                <h1 class="section-title mb-1">Informes de ventas</h1>
                <p class="text-muted mb-0">Pagos Yape verificados y pedidos en efectivo no cancelados.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Volver al panel</a>
        </header>

        <form action="{{ route('admin.reportes') }}" method="GET" class="card border-0 shadow-sm summary-box mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="desde" class="form-label fw-semibold">Desde</label>
                        <input type="date" class="form-control" id="desde" name="desde" value="{{ $filtros['desde'] ?? $desde->toDateString() }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="hasta" class="form-label fw-semibold">Hasta</label>
                        <input type="date" class="form-control" id="hasta" name="hasta" value="{{ $filtros['hasta'] ?? $hasta->toDateString() }}" required>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">Aplicar periodo</button>
                        <a href="{{ route('admin.reportes') }}" class="btn btn-outline-secondary">Este mes</a>
                    </div>
                    <div class="col-12">
                        <a class="btn btn-outline-success" href="{{ route('admin.reportes.exportar', ['desde' => $desde->toDateString(), 'hasta' => $hasta->toDateString()]) }}">Descargar CSV de ventas</a>
                    </div>
                </div>
                <p class="small text-muted mb-0 mt-3">El periodo máximo es de 366 días. Pedidos cancelados y pagos Yape no verificados se excluyen.</p>
            </div>
        </form>

        <div class="row g-3 mb-4">
            <div class="col-sm-4">
                <div class="card summary-box h-100"><div class="card-body p-3">
                    <div class="small text-muted">Ventas confirmadas</div>
                    <div class="fs-3 fw-bold">S/ {{ number_format($totalVentas, 2) }}</div>
                </div></div>
            </div>
            <div class="col-sm-4">
                <div class="card summary-box h-100"><div class="card-body p-3">
                    <div class="small text-muted">Pedidos incluidos</div>
                    <div class="fs-3 fw-bold">{{ $cantidadPedidos }}</div>
                </div></div>
            </div>
            <div class="col-sm-4">
                <div class="card summary-box h-100"><div class="card-body p-3">
                    <div class="small text-muted">Ticket promedio</div>
                    <div class="fs-3 fw-bold">S/ {{ number_format($ticketPromedio, 2) }}</div>
                </div></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <section class="card border-0 shadow-sm summary-box h-100">
                    <div class="card-body p-3 p-lg-4">
                        <h3 class="h5 fw-bold">Ventas por día</h3>
                        @if ($ventasDiarias->isEmpty())
                            <p class="text-muted mb-0">No hay ventas confirmadas en este periodo.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead><tr><th>Fecha</th><th class="text-end">Ventas</th></tr></thead>
                                    <tbody>
                                        @foreach ($ventasDiarias as $venta)
                                            <tr>
                                                <td>{{ \Illuminate\Support\Carbon::parse($venta->fecha)->format('d/m/Y') }}</td>
                                                <td class="text-end">S/ {{ number_format($venta->total, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </section>
            </div>
            <div class="col-lg-5">
                <section class="card border-0 shadow-sm summary-box h-100">
                    <div class="card-body p-3 p-lg-4">
                        <h3 class="h5 fw-bold">Platos más vendidos</h3>
                        @if ($platosVendidos->isEmpty())
                            <p class="text-muted mb-0">No hay productos incluidos en este periodo.</p>
                        @else
                            <ol class="list-group list-group-numbered list-group-flush">
                                @foreach ($platosVendidos as $plato)
                                    <li class="list-group-item d-flex justify-content-between gap-3 px-0">
                                        <span>{{ $plato->nombre }} <small class="text-muted">×{{ $plato->cantidad }}</small></span>
                                        <strong class="text-nowrap">S/ {{ number_format($plato->total, 2) }}</strong>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
