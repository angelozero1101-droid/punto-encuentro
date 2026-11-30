@extends('layout')

@section('content')
    <section class="hero admin-dashboard-hero" aria-labelledby="dashboardTitle">
        <div class="container d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div>
                <span class="admin-dashboard-eyebrow">PANEL DE CONTROL</span>
                <h1 id="dashboardTitle">Vista general</h1>
                <p class="mb-0">Estado operativo en vivo de ventas, pedidos, inventario y atención del local.</p>
            </div>
            <div class="admin-dashboard-heading-actions">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-primary admin-refresh-button" aria-label="Actualizar vista general">
                    <span aria-hidden="true">↻</span> Actualizar
                </a>
            </div>
        </div>
        <div class="container">
            <div id="newOrdersNotice" class="alert alert-warning mt-3 mb-0" role="status" aria-live="polite" hidden>
                <strong id="newOrdersCount"></strong>
                <span id="newOrdersList"></span>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small id="ordersPollingStatus" role="status">Avisos de pedidos activos mientras este panel está abierto.</small>
                <button type="button" class="btn btn-sm" id="toggleOrderSound" aria-pressed="false">
                    Activar sonido de pedidos
                </button>
            </div>
            @if ($pagosPorVerificar > 0)
                <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                    <span><strong>{{ $pagosPorVerificar }}</strong> pago(s) Yape pendientes de revisión.</span>
                    <a href="{{ route('admin.pagos') }}" class="btn btn-sm btn-outline-dark">Revisar pagos</a>
                </div>
            @endif
        </div>
    </section>

    <div class="container py-4 admin-dashboard-content">
        @if ($pendientes > 0 || $pagosPorVerificar > 0 || $stockBajo->isNotEmpty() || $ingredientesStockBajo->isNotEmpty())
            <section class="admin-notice-center mb-3" aria-label="Avisos que requieren atención">
                @if ($pendientes > 0)
                    <a href="{{ route('admin.pedidos', ['estado' => 'pendiente']) }}">
                        <strong>{{ $pendientes }}</strong>
                        <span>pedido(s) pendiente(s)</span>
                    </a>
                @endif
                @if ($pagosPorVerificar > 0)
                    <a href="{{ route('admin.pagos') }}" class="is-warning">
                        <strong>{{ $pagosPorVerificar }}</strong>
                        <span>Yape por revisar</span>
                    </a>
                @endif
                @if ($stockBajo->isNotEmpty() || $ingredientesStockBajo->isNotEmpty())
                    <a href="{{ route('admin.inventario') }}" class="is-danger">
                        <strong>{{ $stockBajo->count() + $ingredientesStockBajo->count() }}</strong>
                        <span>alertas de stock</span>
                    </a>
                @endif
            </section>
        @endif
        <div class="row g-3 admin-metrics">
            <div class="col-6 col-lg-4 col-xxl-2">
                <article class="card border-0 shadow-sm h-100 summary-box admin-metric-card admin-metric-sales">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-semibold">Ventas de hoy</div>
                        <div class="fs-4 fw-bold text-primary mt-2">S/ {{ number_format($totalHoy, 2) }}</div>
                        <small class="text-muted">Pagos válidos</small>
                    </div>
                </article>
            </div>
            <div class="col-6 col-lg-4 col-xxl-2">
                <article class="card border-0 shadow-sm h-100 summary-box admin-metric-card admin-metric-orders">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-semibold">Pedidos de hoy</div>
                        <div class="fs-4 fw-bold text-primary mt-2">{{ $pedidosHoy }}</div>
                        <small class="text-muted">Órdenes recibidas</small>
                    </div>
                </article>
            </div>
            <div class="col-6 col-lg-4 col-xxl-2">
                <article class="card border-0 shadow-sm h-100 summary-box admin-metric-card admin-metric-active">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-semibold">Pedidos activos</div>
                        <div class="fs-4 fw-bold text-warning mt-2">{{ $pedidosActivos }}</div>
                        <small class="text-muted">Pendientes o en cocina</small>
                    </div>
                </article>
            </div>
            <div class="col-6 col-lg-4 col-xxl-2">
                <article class="card border-0 shadow-sm h-100 summary-box admin-metric-card admin-metric-monthly">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-semibold">Ventas este mes</div>
                        <div class="fs-4 fw-bold text-primary mt-2">S/ {{ number_format($totalMes, 2) }}</div>
                        <small class="text-muted">Pagos válidos</small>
                    </div>
                </article>
            </div>
            <div class="col-6 col-lg-4 col-xxl-2">
                <a href="{{ route('admin.pagos') }}" class="card border-0 shadow-sm h-100 summary-box admin-metric-card admin-metric-yape admin-metric-link">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-semibold">Yape por revisar</div>
                        <div class="fs-4 fw-bold text-warning mt-2">{{ $pagosPorVerificar }}</div>
                        <small class="text-muted">Requieren validación</small>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-4 col-xxl-2">
                <article class="card border-0 shadow-sm h-100 summary-box admin-metric-card admin-metric-stock">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-semibold">Alertas de stock</div>
                        <div class="fs-4 fw-bold text-danger mt-2">{{ $stockBajo->count() + $ingredientesStockBajo->count() }}</div>
                        <small class="text-muted">Platos e insumos</small>
                    </div>
                </article>
            </div>
        </div>

        <div class="row g-3 mt-4">
            <div class="col-lg-5">
                <section class="card border-0 shadow-sm summary-box h-100" aria-labelledby="bestSellersTitle">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-1">
                            <h2 id="bestSellersTitle" class="h5 fw-bold mb-0">Platos más vendidos</h2>
                            <a href="{{ route('platos.index') }}" class="btn btn-sm btn-outline-primary">Ver carta</a>
                        </div>
                        <p class="small text-muted mb-3">Unidades pedidas; no cuenta cancelados ni Yape sin verificar.</p>
                        <div class="admin-insight-list">
                            @forelse ($platosMasVendidos as $platoVendido)
                                <div class="admin-insight-row">
                                    <div class="admin-insight-copy">
                                        <span class="admin-rank">#{{ $loop->iteration }}</span>
                                        <strong>{{ $platoVendido->nombre }}</strong>
                                    </div>
                                    <span class="admin-insight-value">{{ $platoVendido->unidades }} unidades</span>
                                </div>
                            @empty
                                <p class="small text-muted mb-0">Aún no hay ventas válidas para mostrar un ranking.</p>
                            @endforelse
                        </div>
                    </div>
                </section>
            </div>
            <div class="col-lg-7">
                <section class="card border-0 shadow-sm summary-box h-100" aria-labelledby="deliveryBreakdownTitle">
                    <div class="card-body p-4">
                        <h2 id="deliveryBreakdownTitle" class="h5 fw-bold mb-1">Pedidos por modalidad</h2>
                        <p class="small text-muted mb-3">Pedidos registrados que no han sido cancelados.</p>
                        <div class="admin-insight-list">
                            @foreach (['delivery' => 'Delivery', 'recojo' => 'Recojo en local', 'otro' => 'Otra modalidad'] as $modalidad => $nombreModalidad)
                                @php $cantidadModalidad = (int) ($pedidosPorModalidad->get($modalidad)->cantidad ?? 0); @endphp
                                <div class="admin-insight-row">
                                    <div class="admin-insight-copy">
                                        <strong>{{ $nombreModalidad }}</strong>
                                        <small>Pedidos registrados</small>
                                    </div>
                                    <span class="admin-insight-value">{{ $cantidadModalidad }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="dashboard-actions my-4">
            <section class="mb-4" aria-labelledby="dailyActionsTitle">
                <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
                    <h2 id="dailyActionsTitle" class="h5 fw-bold mb-0">Operación diaria</h2>
                    <span class="small text-muted">Lo que necesita atención ahora</span>
                </div>
                <nav class="d-flex gap-2 flex-wrap" aria-label="Acciones de operación diaria">
                    <a href="{{ route('admin.pedidos', ['estado' => 'pendiente']) }}" class="btn btn-primary">
                        Pedidos pendientes <span class="badge text-bg-light ms-1">{{ $pendientes }}</span>
                    </a>
                    <a href="{{ route('admin.cocina') }}" class="btn btn-outline-primary">Comanda de cocina</a>
                    <a href="{{ route('admin.pagos') }}" class="btn btn-outline-warning">
                        Revisar pagos Yape <span class="badge text-bg-warning ms-1">{{ $pagosPorVerificar }}</span>
                    </a>
                </nav>
            </section>

            <section class="card border-0 shadow-sm summary-box" aria-labelledby="managementActionsTitle">
                <div class="card-body p-4">
                    <h2 id="managementActionsTitle" class="h5 fw-bold mb-1">Gestión del local</h2>
                    <p class="small text-muted mb-3">Menú, inventario, equipo y configuración.</p>
                    <nav class="d-flex gap-2 flex-wrap" aria-label="Gestión del restaurante">
                        <a href="{{ route('platos.index') }}" class="btn btn-sm btn-outline-primary">Platos y menú</a>
                        <a href="{{ route('admin.inventario') }}" class="btn btn-sm btn-outline-primary">Inventario</a>
                        <a href="{{ route('admin.promociones') }}" class="btn btn-sm btn-outline-primary">Promociones</a>
                        <a href="{{ route('admin.delivery-zones') }}" class="btn btn-sm btn-outline-primary">Zonas de delivery</a>
                        <a href="{{ route('admin.reportes') }}" class="btn btn-sm btn-outline-primary">Reportes</a>
                        <a href="{{ route('admin.usuarios') }}" class="btn btn-sm btn-outline-primary">Usuarios y roles</a>
                        <a href="{{ route('admin.actividad') }}" class="btn btn-sm btn-outline-primary">Actividad administrativa</a>
                        <a href="{{ route('admin.configuracion') }}" class="btn btn-sm btn-outline-primary">Configuración</a>
                        <a href="{{ route('menu') }}" class="btn btn-sm btn-outline-secondary">Ver tienda</a>
                    </nav>
                </div>
            </section>
        </div>

        @if ($stockBajo->isNotEmpty())
            <section class="alert alert-warning" aria-labelledby="lowStockTitle">
                <h2 id="lowStockTitle" class="h5 fw-bold">Aviso de bajo stock</h2>
                <p class="mb-2">Estos platos tienen cinco unidades o menos:</p>
                <ul class="mb-0">
                    @foreach ($stockBajo as $platoBajo)
                        <li>{{ $platoBajo->nombre }}: {{ $platoBajo->stock }} unidad(es)</li>
                    @endforeach
                </ul>
            </section>
        @endif
        @if ($ingredientesStockBajo->isNotEmpty())
            <section class="alert alert-danger" aria-labelledby="lowIngredientTitle">
                <h2 id="lowIngredientTitle" class="h5 fw-bold">Materias primas por reponer</h2>
                <ul class="mb-0">
                    @foreach ($ingredientesStockBajo as $ingrediente)
                        <li>{{ $ingrediente->name }}: {{ $ingrediente->stock }} {{ $ingrediente->unit }} (mínimo {{ $ingrediente->low_stock_threshold }})</li>
                    @endforeach
                </ul>
            </section>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm summary-box h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-1">Ventas de los últimos 7 días</h2>
                        <p class="text-muted small">Yape solo cuenta después de verificarse; se excluyen cancelados.</p>
                        <div style="height: 300px;">
                            <canvas id="salesChart" aria-label="Gráfico de ventas de los últimos siete días" role="img"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm summary-box h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-1">Pedidos por estado</h2>
                        <p class="text-muted small">Distribución de todas las órdenes.</p>
                        <div style="height: 300px;">
                            <canvas id="statusChart" aria-label="Gráfico de pedidos por estado" role="img"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="mt-5 admin-recent-orders">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="section-title mb-1">Pedidos recientes</h2>
                    <p class="text-muted mb-0">Las últimas cinco órdenes recibidas.</p>
                </div>
                <a href="{{ route('admin.pedidos') }}" class="btn btn-outline-primary">Historial completo</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle bg-white shadow-sm rounded overflow-hidden">
                    <caption class="visually-hidden">Últimas cinco órdenes recibidas por el restaurante</caption>
                    <thead>
                        <tr>
                            <th scope="col">Pedido</th>
                            <th scope="col" class="admin-recent-client">Cliente</th>
                            <th scope="col" class="admin-recent-date">Fecha</th>
                            <th scope="col">Total</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ultimosPedidos as $pedido)
                            <tr>
                                <td class="fw-semibold">
                                    #{{ $pedido->id }}
                                    <span class="admin-recent-mobile-details">
                                        {{ $pedido->cliente }} · {{ $pedido->created_at->format('d/m/Y H:i') }}
                                    </span>
                                </td>
                                <td class="admin-recent-client">{{ $pedido->cliente }}</td>
                                <td class="admin-recent-date">{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                                <td>S/ {{ number_format($pedido->total, 2) }}</td>
                                <td>{{ ucfirst($pedido->estado) }}</td>
                                <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.pedidos.show', $pedido) }}">Detalle</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Todavía no hay pedidos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const salesLabels = @json($ventasSemana->pluck('fecha'));
        const salesValues = @json($ventasSemana->pluck('total'));
        const orderStatusLabels = @json($estadosPedidos->keys()->map(fn ($estado) => ucfirst($estado))->values());
        const orderStatusValues = @json($estadosPedidos->values());

        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Ventas (S/)',
                    data: salesValues,
                    borderColor: '#58684f',
                    backgroundColor: 'rgba(88, 104, 79, 0.14)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#c17a42'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: orderStatusLabels,
                datasets: [{
                    data: orderStatusValues,
                    backgroundColor: ['#c17a42', '#6b8190', '#426b4f', '#a64d42'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        let lastOrderId = {{ (int) ($ultimoPedidoId ?? 0) }};
        let audioContext = null;
        let soundEnabled = false;
        const soundButton = document.getElementById('toggleOrderSound');
        const pollingStatus = document.getElementById('ordersPollingStatus');
        const notice = document.getElementById('newOrdersNotice');
        const noticeCount = document.getElementById('newOrdersCount');
        const noticeList = document.getElementById('newOrdersList');
        const newOrdersUrl = @json(route('admin.pedidos.nuevos'));

        soundButton.addEventListener('click', async () => {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;
            if (!AudioContextClass) {
                pollingStatus.textContent = 'Este navegador no permite activar avisos sonoros.';
                return;
            }

            audioContext ??= new AudioContextClass();
            await audioContext.resume();
            soundEnabled = !soundEnabled;
            soundButton.setAttribute('aria-pressed', String(soundEnabled));
            soundButton.textContent = soundEnabled ? 'Silenciar avisos' : 'Activar sonido de pedidos';
        });

        function playNewOrderSound() {
            if (!soundEnabled || !audioContext) return;
            const oscillator = audioContext.createOscillator();
            const gain = audioContext.createGain();
            oscillator.type = 'sine';
            oscillator.frequency.value = 880;
            gain.gain.setValueAtTime(0.0001, audioContext.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.12, audioContext.currentTime + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.0001, audioContext.currentTime + 0.35);
            oscillator.connect(gain);
            gain.connect(audioContext.destination);
            oscillator.start();
            oscillator.stop(audioContext.currentTime + 0.36);
        }

        async function checkForNewOrders() {
            if (document.hidden) return;
            try {
                const response = await fetch(`${newOrdersUrl}?despues_de=${lastOrderId}`, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin'
                });
                if (!response.ok) throw new Error(`No se pudieron consultar pedidos nuevos (${response.status}).`);
                const data = await response.json();
                if (data.ultimo_id > lastOrderId) {
                    lastOrderId = data.ultimo_id;
                    notice.hidden = false;
                    noticeCount.textContent = `${data.cantidad} pedido(s) nuevo(s). `;
                    noticeList.replaceChildren();
                    for (const pedido of data.pedidos) {
                        const link = document.createElement('a');
                        link.href = pedido.url;
                        link.className = 'alert-link me-2';
                        link.textContent = `#${pedido.id} · ${pedido.cliente}`;
                        noticeList.append(link);
                    }
                    playNewOrderSound();
                }
                pollingStatus.textContent = 'Avisos de pedidos activos mientras este panel está abierto.';
            } catch (error) {
                console.error(error);
                pollingStatus.textContent = 'No se pudieron actualizar los pedidos. Revisa la conexión y vuelve a cargar el panel.';
            }
        }

        window.setInterval(checkForNewOrders, 30000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) checkForNewOrders();
        });
    </script>
@endpush
