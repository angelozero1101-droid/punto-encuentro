@extends('layout')

@section('content')
    <div class="container py-4">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">OPERACIÓN DIARIA</span>
                <h1 class="section-title mb-1">Comanda de cocina</h1>
                <p class="text-muted mb-0">Pedidos pendientes y en preparación, ordenados por prioridad.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap justify-content-end">
                <button class="btn btn-outline-primary" type="button" id="toggleKitchenSound" aria-pressed="false">Activar sonido</button>
                <button class="btn btn-outline-primary" type="button" onclick="window.print()">Imprimir</button>
                @if (auth()->user()->is_admin || auth()->user()->role === 'admin')
                    <a class="btn btn-outline-secondary" href="{{ route('admin.dashboard') }}">Panel</a>
                @else
                    <span class="btn btn-outline-secondary" aria-live="polite">Actualizado</span>
                @endif
            </div>
        </header>

        <div class="kitchen-statusbar mb-3" role="status" aria-live="polite">
            <span id="kitchenPollingStatus">Actualización automática activa.</span>
            <span>
                <strong>{{ $pedidos->where('estado', 'pendiente')->count() }}</strong> pendientes
                · <strong>{{ $pedidos->where('estado', 'preparando')->count() }}</strong> preparando
            </span>
        </div>

        <div class="row g-3">
            @forelse ($pedidos as $pedido)
                <div class="col-md-6 col-xl-4">
                    @php
                        $elapsedMinutes = max(0, (int) $pedido->created_at->diffInMinutes(now()));
                        $prepMinutes = max(5, (int) (\App\Models\RestaurantSetting::current()['estimated_prep_minutes'] ?? 30));
                        $isDelayed = $elapsedMinutes >= $prepMinutes;
                        $targetTime = $pedido->scheduled_for
                            ? $pedido->scheduled_for
                            : $pedido->created_at->copy()->addMinutes($prepMinutes);
                        $timeLabel = $elapsedMinutes < 60
                            ? $elapsedMinutes . ' min'
                            : intdiv($elapsedMinutes, 60) . ' h ' . ($elapsedMinutes % 60) . ' min';
                    @endphp
                    <article class="card border-0 shadow-sm h-100 kitchen-order-card {{ $isDelayed ? 'kitchen-order-delayed' : '' }}">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between gap-2">
                                <h2 class="h4 fw-bold">#{{ $pedido->id }}</h2>
                                <div class="text-end">
                                    <span class="badge {{ $pedido->estado === 'preparando' ? 'text-bg-primary' : 'text-bg-warning' }}">
                                        {{ ucfirst($pedido->estado) }}
                                    </span>
                                    <span class="kitchen-time {{ $isDelayed ? 'is-delayed' : '' }}">{{ $timeLabel }}</span>
                                </div>
                            </div>
                            <p class="small text-muted">{{ $pedido->created_at->format('d/m/Y H:i') }}
                                @if ($pedido->scheduled_for)
                                    · Programado {{ $pedido->scheduled_for->format('d/m H:i') }}
                                @endif
                            </p>
                            <div class="kitchen-target-time {{ $isDelayed ? 'is-delayed' : '' }}">
                                {{ $pedido->scheduled_for ? 'Hora programada' : 'Hora objetivo' }}:
                                <strong>{{ $targetTime->format('H:i') }}</strong>
                            </div>
                            <div class="kitchen-order-meta">
                                <strong>{{ $pedido->cliente }}</strong>
                                <span>{{ $pedido->tipo_entrega === 'recojo' ? 'Recojo' : 'Delivery' }}</span>
                                @if ($pedido->telefono)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $pedido->telefono) }}">{{ $pedido->telefono }}</a>
                                @endif
                            </div>
                            <ul class="list-group list-group-flush mb-3">
                                @foreach ($pedido->items as $item)
                                    <li class="list-group-item px-0">
                                        <strong>{{ $item->cantidad }}×</strong> {{ $item->plato?->nombre ?? 'Plato retirado' }}
                                        @foreach ($item->selected_options ?? [] as $option)
                                            <span class="kitchen-option">{{ $option['group_name'] ?? 'Opción' }}: {{ $option['name'] ?? '' }}</span>
                                        @endforeach
                                    </li>
                                @endforeach
                            </ul>
                            @if ($pedido->indicaciones)
                                <div class="alert alert-warning"><strong>Indicaciones:</strong><br>{{ $pedido->indicaciones }}</div>
                            @endif
                            @if ($pedido->metodo_pago === 'yape')
                                <div class="kitchen-payment {{ $pedido->estado_pago === 'verificado' ? 'is-confirmed' : '' }}">
                                    Yape · {{ $pedido->estado_pago === 'verificado' ? 'Pago confirmado' : ucfirst($pedido->estado_pago) }}
                                    @if ($pedido->estado_pago !== 'verificado')
                                        <a href="{{ route('admin.pagos') }}">Revisar pago</a>
                                    @endif
                                </div>
                            @else
                                <div class="kitchen-payment">Efectivo · Pago en entrega</div>
                            @endif
                            @if ($pedido->estado === 'pendiente')
                                <form action="{{ route('admin.cocina.estado', $pedido) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="estado" value="preparando">
                                    <button class="btn btn-primary w-100">Iniciar preparación</button>
                                </form>
                            @else
                                <form action="{{ route('admin.cocina.estado', $pedido) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="estado" value="entregado">
                                    <button class="btn btn-success w-100">Marcar como listo / entregado</button>
                                </form>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-success">No hay pedidos pendientes de preparación.</div></div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const status = document.getElementById('kitchenPollingStatus');
            const soundButton = document.getElementById('toggleKitchenSound');
            let audioContext = null;
            let soundEnabled = false;
            let lastOrderId = {{ (int) ($pedidos->max('id') ?? 0) }};

            soundButton?.addEventListener('click', async () => {
                const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (!AudioContextClass) {
                    status.textContent = 'Este navegador no permite activar avisos sonoros.';
                    return;
                }

                audioContext ??= new AudioContextClass();
                await audioContext.resume();
                soundEnabled = !soundEnabled;
                soundButton.setAttribute('aria-pressed', String(soundEnabled));
                soundButton.textContent = soundEnabled ? 'Silenciar sonido' : 'Activar sonido';
            });

            const playAlert = () => {
                if (!soundEnabled || !audioContext) return;
                const oscillator = audioContext.createOscillator();
                const gain = audioContext.createGain();
                oscillator.type = 'sine';
                oscillator.frequency.value = 820;
                gain.gain.setValueAtTime(0.0001, audioContext.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.11, audioContext.currentTime + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, audioContext.currentTime + 0.42);
                oscillator.connect(gain);
                gain.connect(audioContext.destination);
                oscillator.start();
                oscillator.stop(audioContext.currentTime + 0.43);
            };

            const refreshKitchen = async () => {
                if (document.hidden) return;
                try {
                    const response = await fetch(@json(route('admin.pedidos.nuevos')) + '?despues_de=' + lastOrderId, {
                        headers: { Accept: 'application/json' },
                        credentials: 'same-origin',
                    });
                    if (!response.ok) throw new Error('No se pudo consultar la comanda.');
                    const data = await response.json();
                    if (data.cantidad > 0) {
                        playAlert();
                        status.textContent = data.cantidad + ' pedido(s) nuevo(s). Actualizando comanda…';
                        window.setTimeout(() => window.location.reload(), 600);
                    } else {
                        status.textContent = 'Actualización automática activa.';
                    }
                    lastOrderId = data.ultimo_id;
                } catch (error) {
                    status.textContent = 'No se pudo actualizar. Revisa la conexión.';
                }
            };

            window.setInterval(refreshKitchen, 15000);
        })();
    </script>
@endpush

@push('styles')
    <style>
        .kitchen-statusbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.65rem 0.8rem;
            border: 1px solid #d7e4dc;
            border-radius: 12px;
            background: #f7faf8;
            color: #58675f;
            font-size: 0.78rem;
        }

        .kitchen-order-card {
            border-top: 4px solid #c28a31 !important;
        }

        .kitchen-order-card:has(.text-bg-primary) {
            border-top-color: #1265b4 !important;
        }

        .kitchen-order-delayed {
            border-top-color: #b94e47 !important;
            box-shadow: 0 8px 22px rgba(185, 78, 71, 0.12) !important;
        }

        .kitchen-time {
            display: block;
            margin-top: 0.35rem;
            color: #66766d;
            font-size: 0.68rem;
            font-weight: 800;
        }

        .kitchen-time.is-delayed {
            color: #9a3f38;
        }

        .kitchen-order-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem 0.55rem;
            margin-bottom: 0.75rem;
            color: #53665b;
            font-size: 0.78rem;
        }

        .kitchen-order-meta span {
            padding: 0.08rem 0.42rem;
            border-radius: 999px;
            background: #edf3ef;
        }

        .kitchen-order-meta a {
            color: #2169a9;
            font-weight: 750;
        }

        .kitchen-target-time {
            margin: -0.35rem 0 0.75rem;
            color: #5d6f65;
            font-size: 0.76rem;
        }

        .kitchen-target-time.is-delayed {
            color: #9a3f38;
        }

        .kitchen-payment {
            margin: 0 0 0.75rem;
            padding: 0.5rem 0.62rem;
            border: 1px solid #eadcae;
            border-radius: 9px;
            background: #fffaf0;
            color: #765000;
            font-size: 0.72rem;
            font-weight: 750;
        }

        .kitchen-payment.is-confirmed {
            border-color: #bdd7c5;
            background: #f1f8f3;
            color: #426b4f;
        }

        .kitchen-payment a {
            margin-left: 0.25rem;
            color: #765000;
            text-decoration: underline;
        }

        .kitchen-option {
            display: block;
            margin-left: 1.55rem;
            color: #65756d;
            font-size: 0.72rem;
        }

        @media print {
            .admin-app-shell { display: block !important; }
            .admin-sidebar, .admin-topbar, .admin-footer, .admin-page-heading, .kitchen-statusbar, .btn, form { display: none !important; }
            body { background: #fff !important; }
            .card { box-shadow: none !important; border: 1px solid #777 !important; break-inside: avoid; }
            .kitchen-order-card { border: 1px solid #777 !important; border-left: 5px solid #777 !important; }
            .kitchen-time { color: #333 !important; }
        }
    </style>
@endpush
