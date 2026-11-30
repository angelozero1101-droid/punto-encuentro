<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::query()->orderBy('name')->paginate(25);

        return view('admin.usuarios', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'cocina', 'cliente'])],
        ]);

        if ($request->user()->is($user) && $data['role'] !== 'admin') {
            throw ValidationException::withMessages([
                'role' => 'No puedes quitarte tu propio acceso de administración.',
            ]);
        }

        $esAdministrador = $user->is_admin || $user->role === 'admin';
        if ($esAdministrador && $data['role'] !== 'admin') {
            $administradores = User::query()
                ->where(fn ($query) => $query->where('is_admin', true)->orWhere('role', 'admin'))
                ->count();
            if ($administradores <= 1) {
                throw ValidationException::withMessages([
                    'role' => 'Debe quedar al menos una cuenta administradora.',
                ]);
            }
        }

        $rolAnterior = $user->role;
        $user->forceFill([
            'role' => $data['role'],
            'is_admin' => $data['role'] === 'admin',
        ])->save();
        AdminActivityLog::record('usuario.rol_actualizado', $user, [
            'rol_anterior' => $rolAnterior,
            'rol_nuevo' => $data['role'],
        ]);

        return back()->with('success', 'El rol de la cuenta se actualizó correctamente.');
    }
}
