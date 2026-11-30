@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">GESTIÓN DEL LOCAL</span>
                <h1 class="section-title mb-1">Actividad administrativa</h1>
                <p class="text-muted mb-0">Registro de cambios en pedidos, pagos, platos y configuración.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Volver al panel</a>
        </header>

        <div class="table-responsive">
            <table class="table table-bordered align-middle bg-white shadow-sm">
                <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Elemento</th><th>Detalle</th></tr></thead>
                <tbody>
                    @forelse ($actividades as $actividad)
                        <tr>
                            <td>{{ $actividad->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $actividad->actor?->name ?? 'Usuario eliminado' }}</td>
                            <td>{{ str_replace(['.', '_'], [' · ', ' '], $actividad->action) }}</td>
                            <td>
                                @if ($actividad->subject_type)
                                    {{ class_basename($actividad->subject_type) }} #{{ $actividad->subject_id }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @foreach ($actividad->details ?? [] as $clave => $valor)
                                    <div><strong>{{ ucfirst(str_replace('_', ' ', $clave)) }}:</strong> {{ is_scalar($valor) ? $valor : json_encode($valor, JSON_UNESCAPED_UNICODE) }}</div>
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Todavía no hay cambios registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $actividades->links() }}
        </div>
    </div>
@endsection
