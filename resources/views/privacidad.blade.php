@extends('layout')

@section('title', 'Privacidad | Punto de Encuentro')
@section('meta_description', 'Información sobre el tratamiento de datos, ubicación, comprobantes y datos de pedidos en Punto de Encuentro.')

@section('content')
    <div class="container py-5">
        <article class="card border-0 shadow-sm summary-box mx-auto" style="max-width: 860px;">
            <div class="card-body p-4 p-lg-5">
                <span class="menu-eyebrow">INFORMACIÓN PARA CLIENTES</span>
                <h1 class="section-title mt-2">Privacidad y datos personales</h1>
                <p class="text-muted">Esta página explica qué datos usa el sitio al realizar un pedido.</p>

                <h2 class="h5 mt-4">Datos del pedido</h2>
                <p>Se pueden registrar nombre, teléfono, dirección, indicaciones y modalidad de entrega para preparar y entregar el pedido.</p>

                <h2 class="h5 mt-4">Ubicación y delivery</h2>
                <p>Si eliges delivery, el sitio puede solicitar ubicación GPS o permitir coordenadas manuales para calcular distancia y tarifa. Las coordenadas se usan para gestionar la entrega y no se publican en enlaces públicos.</p>

                <h2 class="h5 mt-4">Comprobante de Yape</h2>
                <p>El comprobante se guarda de forma privada y solo puede revisarlo el equipo autorizado. Se utiliza para confirmar el pago asociado al pedido.</p>

                <h2 class="h5 mt-4">Uso y conservación</h2>
                <p>Los datos se utilizan para atención, preparación, entrega, seguimiento y prevención de fraude. Los plazos de conservación y los canales de eliminación deben quedar definidos por el responsable del negocio antes de publicar.</p>

                <h2 class="h5 mt-4">Tus opciones</h2>
                <p>Puedes solicitar corrección o eliminación de datos por los canales oficiales del local. No se deben compartir enlaces de comprobantes ni seguimiento con terceros.</p>

                <div class="d-flex gap-2 flex-wrap mt-4">
                    <a href="{{ route('menu') }}" class="btn btn-primary">Volver a la carta</a>
                    <a href="{{ route('ubicacion') }}" class="btn btn-outline-primary">Ubicación y atención</a>
                </div>
            </div>
        </article>
    </div>
@endsection
