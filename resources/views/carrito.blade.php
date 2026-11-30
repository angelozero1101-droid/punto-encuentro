@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="shopper-page-heading">
            <span class="shopper-page-eyebrow">01 / TU PEDIDO</span>
            <h1>Tu pedido</h1>
            <p>Revisa tus platos y cantidades antes de continuar.</p>
        </header>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (empty($carrito))
            <div class="empty-cart-panel">
                <span class="empty-cart-mark" aria-hidden="true">+</span>
                <h2>Tu pedido empieza aquí</h2>
                <p>Explora la carta y agrega los platos que se te antojen.</p>
                <a href="{{ route('menu') }}#nuestro-menu" class="btn btn-primary">Explorar la carta <span aria-hidden="true">→</span></a>
            </div>
        @else
            <form action="{{ route('carrito.actualizar') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered align-middle bg-white shadow-sm rounded overflow-hidden">
                        <thead class="table-light">
                            <tr>
                                <th>Plato</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($carrito as $id => $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item['nombre'] }}
                                        @foreach ($item['options'] ?? [] as $opcion)
                                            <small class="d-block text-muted">{{ $opcion['group_name'] }}: {{ $opcion['name'] }}</small>
                                        @endforeach
                                    </td>
                                    <td>S/ {{ number_format($item['precio'] + ($item['option_amount'] ?? 0), 2) }}</td>
                                    <td style="width: 140px;">
                                        <input
                                            type="number"
                                            name="cantidades[{{ $id }}]"
                                            value="{{ $item['cantidad'] }}"
                                            min="0"
                                            max="99"
                                            step="1"
                                            inputmode="numeric"
                                            aria-label="Cantidad de {{ $item['nombre'] }} (escribe 0 para quitar)"
                                            class="form-control">
                                    </td>
                                    <td>S/ {{ number_format(($item['precio'] + ($item['option_amount'] ?? 0)) * $item['cantidad'], 2) }}</td>
                                    <td>
                                        <button type="submit" formaction="{{ route('carrito.eliminar', $id) }}" formmethod="POST" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                    <div>
                        <p class="text-muted small mb-1">El total puede incluir delivery, que se calcula al ingresar la ubicación.</p>
                        <h4 class="mb-0">Total: <span class="text-primary">S/ {{ number_format($total, 2) }}</span></h4>
                    </div>
                    <div class="d-flex gap-2 flex-wrap mobile-stack-actions">
                        <button type="submit" class="btn btn-outline-primary">Actualizar carrito</button>
                        <button type="submit" formaction="{{ route('carrito.vaciar') }}" formmethod="POST" class="btn btn-outline-secondary" onclick="return confirm('¿Vaciar todos los productos del carrito?')">Vaciar carrito</button>
                        <a href="{{ route('checkout') }}" class="btn btn-primary">Continuar pedido →</a>
                    </div>
                </div>
            </form>
        @endif
    </div>
@endsection
