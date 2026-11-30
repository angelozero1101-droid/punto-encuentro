@extends('layout')

@section('content')
    <div class="container py-5">
        <header class="admin-page-heading">
            <div>
                <span class="admin-page-eyebrow">ADMINISTRACIÓN</span>
                <h1 class="section-title mb-1">Usuarios y roles</h1>
                <p class="text-muted mb-0">Da acceso de cocina solo a cuentas de personal de confianza.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Volver al panel</a>
        </header>

        <div class="alert alert-warning">El rol de cocina solo puede ver y actualizar la comanda. La configuración, los pagos y los datos administrativos siguen restringidos al administrador.</div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle bg-white shadow-sm">
                <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Actualizar</th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.usuarios.update', $user) }}" class="d-flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="role" class="form-select" aria-label="Rol de {{ $user->name }}">
                                        @foreach (['admin' => 'Administrador', 'cocina' => 'Cocina', 'cliente' => 'Cliente'] as $role => $label)
                                            <option value="{{ $role }}" @selected($user->role === $role || ($role === 'admin' && $user->is_admin))>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $users->links() }}
        </div>
    </div>
@endsection
