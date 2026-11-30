@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">GESTIÓN DEL LOCAL</span>
                <h1 class="section-title mb-1">Zonas de delivery</h1>
                <p class="text-muted mb-0">Define una tarifa por zona; el cálculo final sigue verificando la distancia desde el local.</p>
            </div>
            <a href="{{ route('admin.configuracion') }}" class="btn btn-outline-secondary">Configuración</a>
        </header>

        <section class="card border-0 shadow-sm summary-box mb-4">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold">Agregar zona</h2>
                <form method="POST" action="{{ route('admin.delivery-zones.store') }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-4"><label for="name" class="form-label">Nombre (distrito o zona)</label><input class="form-control" id="name" name="name" maxlength="100" required></div>
                    <div class="col-md-3"><label for="fee" class="form-label">Tarifa fija (S/)</label><input class="form-control" id="fee" name="fee" type="number" min="0" step="0.01" required></div>
                    <div class="col-md-3"><label for="max_km" class="form-label">Máximo en km (opcional)</label><input class="form-control" id="max_km" name="max_km" type="number" min="0.1" step="0.1"></div>
                    <div class="col-md-2"><button class="btn btn-primary w-100">Agregar zona</button></div>
                </form>
            </div>
        </section>

        <div class="row g-3">
            @forelse ($zones as $zone)
                <div class="col-lg-6">
                    <article class="card border-0 shadow-sm">
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.delivery-zones.update', $zone) }}" class="row g-2 align-items-end">
                                @csrf
                                @method('PUT')
                                <div class="col-md-5"><label class="form-label">Zona</label><input class="form-control" name="name" value="{{ $zone->name }}" required></div>
                                <div class="col-md-3"><label class="form-label">Tarifa S/</label><input class="form-control" name="fee" type="number" min="0" step="0.01" value="{{ $zone->fee }}" required></div>
                                <div class="col-md-2"><label class="form-label">Máx. km</label><input class="form-control" name="max_km" type="number" min="0.1" step="0.1" value="{{ $zone->max_km }}"></div>
                                <div class="col-md-2">
                                    <input type="hidden" name="active" value="0">
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="active" value="1" @checked($zone->active)><label class="form-check-label">Activa</label></div>
                                    <button class="btn btn-sm btn-outline-primary mt-2">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">No hay zonas específicas. El checkout usa la tarifa general por kilómetro hasta que registres la primera zona.</div></div>
            @endforelse
        </div>
        <div class="mt-3">{{ $zones->links() }}</div>
    </div>
@endsection
