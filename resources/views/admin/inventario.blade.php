@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">GESTIÓN DEL LOCAL</span>
                <h1 class="section-title mb-1">Inventario e ingredientes</h1>
                <p class="text-muted mb-0">Registra existencias y cantidades de cada receta para descontarlas al confirmar pedidos.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Volver al panel</a>
        </header>

        <section class="card border-0 shadow-sm summary-box mb-4">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold">Agregar ingrediente</h2>
                <form method="POST" action="{{ route('admin.ingredientes.store') }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-4"><label class="form-label" for="name">Nombre</label><input class="form-control" id="name" name="name" maxlength="100" required></div>
                    <div class="col-md-2"><label class="form-label" for="unit">Unidad</label><input class="form-control" id="unit" name="unit" placeholder="kg, g, L, unidad" maxlength="20" required></div>
                    <div class="col-md-3"><label class="form-label" for="stock">Existencia</label><input class="form-control" type="number" min="0" step="0.001" id="stock" name="stock" required></div>
                    <div class="col-md-3"><label class="form-label" for="low_stock_threshold">Avisar al llegar a</label><input class="form-control" type="number" min="0" step="0.001" id="low_stock_threshold" name="low_stock_threshold" value="0" required></div>
                    <div class="col-12"><button class="btn btn-primary">Registrar ingrediente</button></div>
                </form>
            </div>
        </section>

        <section class="mb-5">
            <h2 class="h4 fw-bold">Existencias</h2>
            <div class="table-responsive">
                <table class="table table-bordered align-middle bg-white shadow-sm">
                    <thead><tr><th>Ingrediente</th><th>Unidad</th><th>Stock</th><th>Alerta mínima</th><th>Activo</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($ingredients as $ingredient)
                            <tr class="{{ (float) $ingredient->stock <= (float) $ingredient->low_stock_threshold ? 'table-warning' : '' }}">
                                <td colspan="6">
                                    <form method="POST" action="{{ route('admin.ingredientes.update', $ingredient) }}" class="row g-2 align-items-center">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-md-3"><input class="form-control" name="name" value="{{ $ingredient->name }}" aria-label="Nombre del ingrediente" required></div>
                                        <div class="col-md-2"><input class="form-control" name="unit" value="{{ $ingredient->unit }}" aria-label="Unidad" required></div>
                                        <div class="col-md-2"><input class="form-control" type="number" min="0" step="0.001" name="stock" value="{{ $ingredient->stock }}" aria-label="Existencia" required></div>
                                        <div class="col-md-2"><input class="form-control" type="number" min="0" step="0.001" name="low_stock_threshold" value="{{ $ingredient->low_stock_threshold }}" aria-label="Stock mínimo" required></div>
                                        <div class="col-md-1"><input type="hidden" name="active" value="0"><input class="form-check-input" type="checkbox" name="active" value="1" aria-label="Ingrediente activo" @checked($ingredient->active)></div>
                                        <div class="col-md-2"><button class="btn btn-outline-primary w-100">Guardar</button></div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Registra tus materias primas para comenzar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="h4 fw-bold">Recetas por plato</h2>
            <p class="text-muted">Algunos productos como bebidas envasadas pueden dejarse sin receta. Toda receta configurada descontará inventario al confirmar la orden.</p>
            <div class="row g-3">
                @foreach ($platos as $plato)
                    <div class="col-12">
                        <article class="card border-0 shadow-sm">
                            <div class="card-body p-3 p-lg-4">
                                <h3 class="h5 fw-bold">{{ $plato->nombre }} <small class="text-muted">· {{ $plato->categoria }}</small></h3>
                                <form method="POST" action="{{ route('admin.recetas.update', $plato) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle">
                                            <thead><tr><th>Ingrediente</th><th>Cantidad por plato</th><th>Unidad</th></tr></thead>
                                            <tbody>
                                                @foreach ($plato->recipeItems as $index => $recipe)
                                                    <tr>
                                                        <td>
                                                            <select class="form-select" name="recipe[{{ $index }}][ingredient_id]">
                                                                <option value="">Seleccionar</option>
                                                                @foreach ($ingredients->where('active', true) as $ingredient)
                                                                    <option value="{{ $ingredient->id }}" @selected($recipe->ingredient_id === $ingredient->id)>{{ $ingredient->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td><input class="form-control" type="number" name="recipe[{{ $index }}][quantity]" min="0.001" step="0.001" value="{{ $recipe->quantity }}"></td>
                                                        <td>{{ $recipe->ingredient?->unit }}</td>
                                                    </tr>
                                                @endforeach
                                                @for ($index = $plato->recipeItems->count(); $index < $plato->recipeItems->count() + 3; $index++)
                                                    <tr>
                                                        <td>
                                                            <select class="form-select" name="recipe[{{ $index }}][ingredient_id]">
                                                                <option value="">Sin ingrediente</option>
                                                                @foreach ($ingredients->where('active', true) as $ingredient)
                                                                    <option value="{{ $ingredient->id }}">{{ $ingredient->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td><input class="form-control" type="number" name="recipe[{{ $index }}][quantity]" min="0.001" step="0.001" placeholder="Cantidad"></td>
                                                        <td></td>
                                                    </tr>
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                    <button class="btn btn-outline-primary">Guardar receta</button>
                                </form>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
