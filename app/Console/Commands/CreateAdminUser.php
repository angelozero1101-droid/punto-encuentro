<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Crear de forma interactiva la primera cuenta administradora';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nombre completo'));
        $email = strtolower(trim((string) $this->ask('Correo electrónico')));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Debes ingresar un nombre y un correo electrónico válido.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('Ya existe una cuenta con ese correo. No se modificó ningún usuario.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Contraseña nueva (mínimo 12 caracteres)');
        if (strlen($password) < 12) {
            $this->error('La contraseña debe tener al menos 12 caracteres.');

            return self::FAILURE;
        }

        $confirmation = (string) $this->secret('Confirma la contraseña');
        if (! hash_equals($password, $confirmation)) {
            $this->error('Las contraseñas no coinciden.');

            return self::FAILURE;
        }

        $admin = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        $this->info('Cuenta administradora creada. Inicia sesión y guarda las credenciales de forma segura.');

        return self::SUCCESS;
    }
}
