@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">GESTIÓN DEL LOCAL</span>
                <h1 class="section-title mb-1">Catálogo de platos</h1>
                <p class="text-muted mb-0">Agrega, organiza y publica los productos del menú.</p>
            </div>
            <a href="{{ route('platos.create') }}" class="btn btn-primary">+ Nuevo plato</a>
        </header>

        <form action="{{ route('platos.index') }}" method="GET" class="card border-0 shadow-sm summary-box mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="buscar" class="form-label fw-semibold">Buscar plato</label>
                        <input type="search" name="buscar" id="buscar" class="form-control" value="{{ $filtros['buscar'] ?? '' }}" placeholder="Nombre o descripción">
                    </div>
                    <div class="col-md-3">
                        <label for="categoria" class="form-label fw-semibold">Categoría</label>
                        <select name="categoria" id="categoria" class="form-select">
                            <option value="">Todas</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria }}" @selected(($filtros['categoria'] ?? '') === $categoria)>{{ $categoria }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="disponible" class="form-label fw-semibold">Disponibilidad</label>
                        <select name="disponible" id="disponible" class="form-select">
                            <option value="">Todas</option>
                            <option value="1" @selected(($filtros['disponible'] ?? '') === '1')>Disponible</option>
                            <option value="0" @selected(($filtros['disponible'] ?? '') === '0')>Oculto o agotado</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">Filtrar</button>
                        <a href="{{ route('platos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    </div>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered align-middle bg-white shadow-sm rounded overflow-hidden">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Disponibilidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($platos as $plato)
                        <tr>
                            <td class="fw-semibold">{{ $plato->nombre }}</td>
                            <td>{{ $plato->categoria }}</td>
                            <td>S/ {{ number_format($plato->precio, 2) }}</td>
                            <td>{{ $plato->stock === null ? 'Sin límite' : $plato->stock }}</td>
                            <td>
                                @if ($plato->esta_disponible)
                                    <span class="badge bg-success">Disponible</span>
                                @elseif ($plato->disponible && $plato->stock === 0)
                                    <span class="badge bg-warning text-dark">Agotado</span>
                                @else
                                    <span class="badge bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('platos.edit', $plato) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <form action="{{ route('platos.destroy', $plato) }}" method="POST" onsubmit="return confirm('¿Deseas retirar este plato del catálogo? Si tiene pedidos históricos se ocultará para conservarlos.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No hay platos que coincidan con los filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $platos->links() }}
        </div>
    </div>
@endsection
