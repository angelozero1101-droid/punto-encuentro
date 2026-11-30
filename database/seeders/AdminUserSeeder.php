<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            if ($this->command) {
                $this->command->warn('Se omitió la cuenta de demostración: solo se crea en local o testing.');
            }

            return;
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@puntoencuentro.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
            ]
        );

        $admin->forceFill(['is_admin' => true])->save();
    }
}
