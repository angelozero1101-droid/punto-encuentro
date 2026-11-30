@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">GESTIÓN DEL LOCAL</span>
                <h1 class="section-title mb-1">Promociones y cupones</h1>
                <p class="text-muted mb-0">Los descuentos se verifican y calculan en el servidor.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Volver al panel</a>
        </header>

        <section class="card border-0 shadow-sm summary-box mb-4">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold">Crear promoción</h2>
                <form action="{{ route('admin.promociones.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label" for="code">Código</label>
                            <input class="form-control text-uppercase" id="code" name="code" value="{{ old('code') }}" maxlength="40" pattern="[A-Za-z0-9_-]+" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" for="discount_type">Descuento</label>
                            <select class="form-select" id="discount_type" name="discount_type" required>
                                <option value="percentage" @selected(old('discount_type') === 'percentage')>Porcentaje (%)</option>
                                <option value="fixed" @selected(old('discount_type') === 'fixed')>Monto fijo (S/)</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" for="discount_value">Valor</label>
                            <input type="number" class="form-control" id="discount_value" name="discount_value" min="0.01" max="100000" step="0.01" value="{{ old('discount_value') }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" for="minimum_subtotal">Compra mínima (S/)</label>
                            <input type="number" class="form-control" id="minimum_subtotal" name="minimum_subtotal" min="0" step="0.01" value="{{ old('minimum_subtotal', 0) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="max_uses">Máximo de usos</label>
                            <input type="number" class="form-control" id="max_uses" name="max_uses" min="1" placeholder="Vacío = ilimitado" value="{{ old('max_uses') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="starts_at">Válido desde (opcional)</label>
                            <input type="datetime-local" class="form-control" id="starts_at" name="starts_at" value="{{ old('starts_at') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="ends_at">Válido hasta (opcional)</label>
                            <input type="datetime-local" class="form-control" id="ends_at" name="ends_at" value="{{ old('ends_at') }}">
                        </div>
                        <div class="col-12"><button class="btn btn-primary">Crear código</button></div>
                    </div>
                </form>
            </div>
        </section>

        <section class="table-responsive">
            <table class="table table-bordered align-middle bg-white shadow-sm">
                <thead><tr><th>Código</th><th>Descuento</th><th>Compra mínima</th><th>Usos</th><th>Vigencia</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                    @forelse ($coupons as $coupon)
                        <tr>
                            <td class="fw-bold">{{ $coupon->code }}</td>
                            <td>{{ $coupon->discount_type === 'percentage' ? number_format($coupon->discount_value, 2) . '%' : 'S/ ' . number_format($coupon->discount_value, 2) }}</td>
                            <td>S/ {{ number_format($coupon->minimum_subtotal, 2) }}</td>
                            <td>{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / ' . $coupon->max_uses : '' }}</td>
                            <td>{{ $coupon->starts_at?->format('d/m/Y H:i') ?? 'Ahora' }} – {{ $coupon->ends_at?->format('d/m/Y H:i') ?? 'Sin vencimiento' }}</td>
                            <td>{{ $coupon->active ? 'Activo' : 'Deshabilitado' }}</td>
                            <td>
                                @if ($coupon->active)
                                    <form method="POST" action="{{ route('admin.promociones.destroy', $coupon) }}" onsubmit="return confirm('¿Deshabilitar este código?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Deshabilitar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Todavía no hay promociones.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $coupons->links() }}
        </section>
    </div>
@endsection
