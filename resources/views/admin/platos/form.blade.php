@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">CATÁLOGO</span>
                <h1 class="section-title mb-1">{{ $plato->exists ? 'Editar plato' : 'Nuevo plato' }}</h1>
                <p class="text-muted mb-0">Actualiza el producto que verá el cliente en el menú.</p>
            </div>
            <a href="{{ route('platos.index') }}" class="btn btn-outline-secondary">Volver al catálogo</a>
        </header>

        <div class="card border-0 shadow-sm summary-box mx-auto" style="max-width: 760px;">
            <div class="card-body p-4 p-lg-5">
                <form action="{{ $plato->exists ? route('platos.update', $plato) : route('platos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($plato->exists)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nombre" class="form-label fw-semibold">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $plato->nombre) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="precio" class="form-label fw-semibold">Precio</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio" value="{{ old('precio', $plato->precio) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="stock" class="form-label fw-semibold">Unidades disponibles</label>
                            <input type="number" min="0" max="1000000" step="1" class="form-control" id="stock" name="stock" value="{{ old('stock', $plato->stock) }}" placeholder="Vacío = sin control de stock">
                            <div class="form-text">Al llegar a cero se oculta del menú. Deja vacío si no deseas controlar existencias.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="categoria" class="form-label fw-semibold">Categoría</label>
                            <input type="text" class="form-control" id="categoria" name="categoria" value="{{ old('categoria', $plato->categoria) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="imagen" class="form-label fw-semibold">Imagen por URL (opcional)</label>
                            <input type="url" class="form-control" id="imagen" name="imagen" value="{{ old('imagen', filter_var($plato->imagen, FILTER_VALIDATE_URL) ? $plato->imagen : '') }}" placeholder="https://...">
                            <div class="form-text">Si también cargas un archivo, se usará el archivo.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="imagen_archivo" class="form-label fw-semibold">Subir imagen</label>
                            <input type="file" class="form-control" id="imagen_archivo" name="imagen_archivo" accept=".jpg,.jpeg,.png,.webp">
                            <div class="form-text">JPG, PNG o WebP · Máximo 4 MB.</div>
                        </div>

                        <div class="col-12">
                            <label for="descripcion" class="form-label fw-semibold">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="4" placeholder="Describe el plato...">{{ old('descripcion', $plato->descripcion) }}</textarea>
                        </div>

                        <div class="col-12">
                            <hr>
                            <h3 class="h5 fw-bold">Tamaños, variantes y extras</h3>
                            <p class="small text-muted">Ejemplos: tamaño familiar (+ S/ 8), queso extra (+ S/ 3), sin cebolla (S/ 0). Deja el nombre vacío para omitir la fila.</p>
                            @php
                                $optionRows = old('options', $plato->options->map(fn ($option) => [
                                    'name' => $option->name,
                                    'group_name' => $option->group_name,
                                    'type' => $option->type,
                                    'price_delta' => $option->price_delta,
                                ])->all());
                                $optionRows = array_slice(array_pad($optionRows, max(8, count($optionRows)), []), 0, 20);
                            @endphp
                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead><tr><th>Nombre</th><th>Grupo</th><th>Tipo</th><th>Variación de precio (S/)</th></tr></thead>
                                    <tbody>
                                        @foreach ($optionRows as $index => $option)
                                            <tr>
                                                <td><input class="form-control" name="options[{{ $index }}][name]" value="{{ $option['name'] ?? '' }}" maxlength="100" aria-label="Nombre opción {{ $index + 1 }}"></td>
                                                <td><input class="form-control" name="options[{{ $index }}][group_name]" value="{{ $option['group_name'] ?? 'Extras' }}" maxlength="50" aria-label="Grupo opción {{ $index + 1 }}"></td>
                                                <td>
                                                    <select class="form-select" name="options[{{ $index }}][type]" aria-label="Tipo opción {{ $index + 1 }}">
                                                        <option value="extra" @selected(($option['type'] ?? 'extra') === 'extra')>Extra</option>
                                                        <option value="variant" @selected(($option['type'] ?? '') === 'variant')>Variante</option>
                                                    </select>
                                                </td>
                                                <td><input type="number" step="0.01" min="-99999.99" max="99999.99" class="form-control" name="options[{{ $index }}][price_delta]" value="{{ $option['price_delta'] ?? 0 }}"></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if ($plato->imagenUrl)
                            <div class="mt-3">
                                <img src="{{ $plato->imagenUrl }}" alt="Imagen actual de {{ $plato->nombre }}" class="rounded-4" style="max-width: 180px; max-height: 140px; object-fit: cover;">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" value="1" id="quitar_imagen" name="quitar_imagen" {{ old('quitar_imagen') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="quitar_imagen">Quitar imagen actual</label>
                                </div>
                            </div>
                        @endif

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="disponible" name="disponible" {{ old('disponible', $plato->disponible) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="disponible">Disponible</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4 flex-wrap">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="{{ route('platos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
