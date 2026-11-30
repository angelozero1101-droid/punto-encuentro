@extends('layout')

@section('title', 'Punto de Encuentro | Carta y pedidos')
@section('meta_description', 'Consulta la carta de Punto de Encuentro, agrega tus platos favoritos y realiza pedidos de recojo o delivery en Ate.')

@section('content')
    @php
        $ordenPreferido = ['Entradas', 'Fondos', 'Bebidas', 'Postres'];
        $categorias = $categorias->sortBy(function ($platos, $categoria) use ($ordenPreferido) {
            $posicion = array_search($categoria, $ordenPreferido, true);

            return sprintf('%02d-%s', $posicion === false ? count($ordenPreferido) : $posicion, mb_strtolower($categoria));
        });
        $platosDeComida = $categorias->reject(
            fn ($platos, $categoria) => str_contains(mb_strtolower($categoria), 'bebida')
        );
        $platosDisponibles = $platosDeComida->flatten();
        $platoDestacado = $platosDisponibles->first(
            fn ($plato) => str_starts_with($plato->imagen ?? '', 'images/platos/')
        ) ?? $platosDisponibles->first();
    @endphp
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-copy">
                    <span class="hero-kicker">Punto de Encuentro · cocina peruana</span>
                    <h1>Perú sabe mejor <em>cuando se comparte.</em></h1>
                    <p>Una mesa para todos tus antojos: platos de casa, sabores peruanos y algo rico para compartir.</p>
                    <div class="hero-actions">
                        <a href="#nuestro-menu" class="btn btn-primary btn-lg">Explorar la carta <span aria-hidden="true">↘</span></a>
                        <a href="{{ route('ubicacion') }}" class="hero-location-link">Conoce dónde estamos <span aria-hidden="true">→</span></a>
                    </div>
                </div>
                <div class="hero-visual {{ $platoDestacado ? '' : 'hero-visual-empty' }}">
                    @if ($platoDestacado)
                        <img
                            src="{{ $platoDestacado->imagenUrl ?: 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1400&q=85' }}"
                            alt="{{ $platoDestacado->nombre }}"
                            fetchpriority="high">
                    @endif
                    <div class="hero-dish-caption">
                        <div>
                            <small>{{ $platoDestacado ? 'Para empezar con ganas' : 'Punto de Encuentro' }}</small>
                            <strong>{{ $platoDestacado?->nombre ?? 'Cocina con sabor a casa' }}</strong>
                        </div>
                        @if ($platoDestacado)
                            <a href="#plato-{{ $platoDestacado->id }}" class="hero-dish-link">
                                <span>S/ {{ number_format($platoDestacado->precio, 2) }}</span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        @endif
                    </div>
                    <span class="hero-visual-index">
                        <img src="{{ asset('pwa-icon.svg') }}" alt="">
                        SABORES DE ATE
                    </span>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="menu-intro-row" aria-label="Lo que encontrarás">
            <span><i aria-hidden="true">✳</i> Cocina peruana</span>
            <span><i aria-hidden="true">✳</i> Hecho al momento</span>
            <span><i aria-hidden="true">✳</i> Para disfrutar en compañía</span>
            @if ($restaurantTodayHours)
                <span><i aria-hidden="true">◷</i> Hoy: {{ $restaurantTodayHours }}</span>
            @endif
            @if ($restaurantAddress)
                <a href="{{ route('ubicacion') }}"><i aria-hidden="true">↗</i> {{ $restaurantAddress }}</a>
            @endif
            <a href="{{ route('ubicacion') }}"><i aria-hidden="true">↗</i> Ubicación y atención</a>
            @if ($restaurantWhatsappNumber !== '')
                <a href="https://wa.me/{{ $restaurantWhatsappNumber }}?text={{ rawurlencode('Hola, quisiera hacer una consulta sobre la carta de Punto de Encuentro.') }}" target="_blank" rel="noopener noreferrer">
                    <i aria-hidden="true">↗</i> ¿Una consulta? Escríbenos
                </a>
            @endif
        </div>

        @unless ($acceptingOrders)
            <div class="alert alert-warning mb-4">
                El local está fuera de horario o pausó pedidos inmediatos.
                @if (\App\Models\RestaurantSetting::current()['allow_scheduled_orders'])
                    Puedes programar tu pedido para una hora de atención desde el checkout.
                @else
                    No se están aceptando pedidos por el momento.
                @endif
            </div>
        @endunless

        <div id="nuestro-menu" class="menu-heading d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-4 mb-4">
            <div>
                <span class="menu-eyebrow">01 / HECHO PARA DISFRUTAR</span>
                <h2 class="section-title mb-2">Nuestra carta</h2>
                <p class="text-muted mb-0">Encuentra tu próximo favorito entre sabores de siempre.</p>
            </div>
            @if ($categorias->isNotEmpty())
                <nav class="category-links d-flex flex-wrap gap-2" aria-label="Ir a una categoría de la carta">
                    @foreach ($categorias as $categoria => $platos)
                        <a href="#categoria-{{ \Illuminate\Support\Str::slug($categoria) }}" class="btn btn-sm btn-outline-secondary">
                            {{ $categoria }}
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>

        <section class="menu-search-panel card border-0 summary-box mb-5" aria-label="Buscar platos">
            <div class="card-body p-3 p-lg-4">
                <form action="{{ route('menu') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label for="buscar" class="form-label fw-semibold">¿Qué se te antoja?</label>
                        <input type="search" id="buscar" name="buscar" class="form-control" value="{{ $buscar }}" placeholder="Prueba con ceviche, pollo...">
                    </div>
                    <div class="col-md-4">
                        <label for="categoria" class="form-label fw-semibold">Ver por categoría</label>
                        <select id="categoria" name="categoria" class="form-select">
                            <option value="">Todas las categorías</option>
                            @foreach ($listaCategorias as $opcionCategoria)
                                <option value="{{ $opcionCategoria }}" @selected($categoriaSeleccionada === $opcionCategoria)>{{ $opcionCategoria }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">Buscar <span aria-hidden="true">→</span></button>
                    </div>
                </form>
            </div>
        </section>

        @if ($categorias->isEmpty())
            <div class="alert alert-info rounded-4 p-4">
                No encontramos platos con esos filtros.
                <a href="{{ route('menu') }}" class="alert-link">Ver el menú completo</a>
            </div>
        @else
            @foreach ($categorias as $categoria => $platos)
                <section id="categoria-{{ \Illuminate\Support\Str::slug($categoria) }}" class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="section-title mb-0">{{ $categoria }}</h2>
                        <span class="category-count">{{ str_pad((string) $platos->count(), 2, '0', STR_PAD_LEFT) }} {{ $platos->count() === 1 ? 'PLATO' : 'PLATOS' }}</span>
                    </div>
                    <div class="row g-4 dish-grid">
                        @foreach ($platos as $plato)
                            <div class="col-sm-6 col-xl-4">
                                @php
                                    $platoAgregado = (int) session('plato_agregado_id') === $plato->id;
                                    $imagenPlato = $plato->imagenUrl;
                                    $ilustracionCategoria = match ($categoria) {
                                        'Entradas' => 'images/illustrations/entradas.svg',
                                        'Bebidas' => 'images/illustrations/bebidas.svg',
                                        'Postres' => 'images/illustrations/postres.svg',
                                        default => 'images/illustrations/fondos.svg',
                                    };
                                @endphp
                                <div id="plato-{{ $plato->id }}" class="card card-plato h-100 {{ $platoAgregado ? 'card-plato-agregado' : '' }}">
                                    <div class="card-plato-image {{ $imagenPlato ? '' : 'card-plato-image-illustration' }}">
                                        <img
                                            src="{{ $imagenPlato ?: asset($ilustracionCategoria) }}"
                                            class="card-img-top"
                                            alt="{{ $imagenPlato ? $plato->nombre : 'Ilustración referencial de ' . $plato->nombre }}"
                                            loading="lazy">
                                        @unless ($imagenPlato)
                                            <span class="card-plato-image-label">Ilustración referencial</span>
                                        @endunless
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <div class="dish-card-title-row d-flex justify-content-between align-items-start gap-2">
                                            <h5 class="card-title mb-0">{{ $plato->nombre }}</h5>
                                            <span class="badge bg-light text-primary fw-bold">{{ $categoria }}</span>
                                        </div>
                                        <p class="card-text text-muted flex-grow-1">{{ $plato->descripcion }}</p>
                                        @if ($plato->stock !== null)
                                            <small class="dish-stock">{{ $plato->stock }} {{ $plato->stock === 1 ? 'unidad disponible' : 'unidades disponibles' }}</small>
                                        @endif
                                        <form action="{{ route('carrito.agregar', $plato) }}" method="POST" class="dish-order-form">
                                            @csrf
                                            @if ($plato->options->isNotEmpty())
                                                <details class="dish-options">
                                                    <summary>Personaliza tu plato</summary>
                                                    <div class="mt-2">
                                                        @foreach ($plato->options->groupBy('group_name') as $grupo => $opciones)
                                                            <div class="small fw-bold mt-2">{{ $grupo }}</div>
                                                            @foreach ($opciones as $opcion)
                                                                <label class="form-check small">
                                                                    <input
                                                                        class="form-check-input"
                                                                        type="{{ $opcion->type === 'variant' ? 'radio' : 'checkbox' }}"
                                                                        name="{{ $opcion->type === 'variant' ? 'options[' . \Illuminate\Support\Str::slug($grupo) . ']' : 'options[]' }}"
                                                                        value="{{ $opcion->id }}">
                                                                    <span class="form-check-label">{{ $opcion->name }}
                                                                        @if ((float) $opcion->price_delta > 0)
                                                                            (+ S/ {{ number_format($opcion->price_delta, 2) }})
                                                                        @elseif ((float) $opcion->price_delta < 0)
                                                                            (− S/ {{ number_format(abs($opcion->price_delta), 2) }})
                                                                        @endif
                                                                    </span>
                                                                </label>
                                                            @endforeach
                                                        @endforeach
                                                    </div>
                                                </details>
                                            @endif
                                            <div class="dish-card-footer">
                                                <span class="precio">S/ {{ number_format($plato->precio, 2) }}</span>
                                                <button type="submit" class="btn btn-primary {{ $platoAgregado ? 'btn-plato-agregado' : '' }}" aria-label="{{ $platoAgregado ? $plato->nombre . ' agregado al carrito' : 'Agregar ' . $plato->nombre . ' al pedido' }}">
                                                    {{ $platoAgregado ? '✓ Agregado' : '+ Agregar' }}
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        @endif
    </div>
@endsection
