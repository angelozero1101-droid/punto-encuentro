@extends('layout')

@section('title', 'Ubicación y atención | Punto de Encuentro')
@section('meta_description', 'Consulta la dirección, horarios y opciones de atención y delivery de Punto de Encuentro.')

@section('content')
    <section class="location-hero">
        <div class="container">
            <span class="menu-eyebrow">PUNTO DE ENCUENTRO · COCINA PERUANA</span>
            <h1>Un buen plato empieza <em>por encontrarnos.</em></h1>
            <p>Consulta nuestra ubicación, los horarios de atención y las opciones para hacer tu pedido.</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="location-info-card h-100">
                    <section class="location-info-section">
                        <span class="location-eyebrow">VISÍTANOS</span>
                        <h2>¿Dónde estamos?</h2>
                        @if ($restaurante['address'])
                            <address>{{ $restaurante['address'] }}</address>
                        @else
                            <p class="location-unconfigured">Estamos actualizando la información de nuestra dirección. Escríbenos y te ayudaremos a coordinar tu visita.</p>
                        @endif
                        @if ($mapaUrl)
                            <a class="btn btn-outline-primary" href="{{ $mapaUrl }}" target="_blank" rel="noopener noreferrer">Cómo llegar en Google Maps <span aria-hidden="true">↗</span></a>
                        @elseif ($whatsappUrl)
                            <a class="btn btn-outline-primary" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Pedir indicaciones por WhatsApp <span aria-hidden="true">↗</span></a>
                        @endif
                    </section>

                    <section class="location-info-section">
                        @if ($horarios !== [])
                            <span class="location-eyebrow">HORARIO SEMANAL</span>
                            <h2>Te esperamos</h2>
                            <dl class="location-hours">
                                @foreach ($horarios as $horario)
                                    <div>
                                        <dt>{{ $horario['dia'] }}</dt>
                                        <dd>{{ $horario['horario'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @else
                            <span class="location-eyebrow">HORARIO DE ATENCIÓN</span>
                            <h2>Confirma antes de visitarnos</h2>
                            <p>Consulta por WhatsApp el horario de hoy y coordinaremos contigo.</p>
                            @if ($whatsappUrl)
                                <a class="location-whatsapp-link" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Consultar horario por WhatsApp <span aria-hidden="true">↗</span></a>
                            @endif
                        @endif
                    </section>

                    <section class="location-info-section location-order-info">
                        <span class="location-eyebrow">TAMBIÉN PUEDES PEDIR</span>
                        <h2>Tu mesa, en casa</h2>
                        <p>
                            @if ($tieneCoordenadas && $restaurante['delivery_rate_per_km'] > 0)
                                Tarifa general: <strong>S/ {{ number_format($restaurante['delivery_rate_per_km'], 2) }} por km en línea recta</strong>.
                                @if ($hayZonasDelivery)
                                    Si seleccionas una zona de reparto, se aplica la tarifa indicada allí.
                                @endif
                                El monto exacto depende de la ubicación que ingreses y se muestra antes de confirmar. También puedes recoger tu pedido en el local.
                            @else
                                Elige recojo en el local al finalizar tu pedido.
                            @endif
                        </p>
                        <a class="btn btn-primary" href="{{ route('menu') }}#nuestro-menu">Explorar la carta <span aria-hidden="true">→</span></a>
                        @if ($whatsappUrl)
                            <a class="location-whatsapp-link" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">¿Tienes una consulta? Escríbenos <span aria-hidden="true">↗</span></a>
                        @endif
                    </section>
                </div>
            </div>

            <div class="col-lg-7">
                @if ($tieneCoordenadas)
                    @php
                        $latitud = (float) $restaurante['latitude'];
                        $longitud = (float) $restaurante['longitude'];
                        $mapaEmbedUrl = 'https://www.openstreetmap.org/export/embed.html?bbox='
                            . ($longitud - 0.012) . ',' . ($latitud - 0.008) . ','
                            . ($longitud + 0.012) . ',' . ($latitud + 0.008)
                            . '&layer=mapnik&marker=' . $latitud . ',' . $longitud;
                    @endphp
                    <div class="location-map-card h-100">
                        <div class="location-map-heading">
                            <span class="location-eyebrow">CÓMO LLEGAR</span>
                            <h2>Encuentra el local</h2>
                        </div>
                        <iframe
                            src="{{ $mapaEmbedUrl }}"
                            title="Mapa de ubicación de Punto de Encuentro"
                            width="100%"
                            height="500"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                @else
                    <div class="location-map-empty h-100">
                        <span class="location-map-mark" aria-hidden="true">⌖</span>
                        <span class="location-eyebrow">UBICACIÓN</span>
                        <h2>Estamos preparando el mapa</h2>
                        <p>Mientras tanto, puedes consultar la dirección y coordinar una visita con nuestro equipo.</p>
                        @if ($whatsappUrl)
                            <a class="btn btn-primary" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Consultar por WhatsApp <span aria-hidden="true">↗</span></a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
