<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run()
    {
        // Administrador principal
        $admin = User::firstOrCreate(
            ['email' => 'admin@simm.local'],
            [
                'name'     => 'Administrador SIMM',
                'password' => Hash::make('simm2024'),
                'phone'    => '',
                'active'   => true,
            ]
        );
        $admin->assignRole('admin');

        // Consultor de ejemplo
        $consultor = User::firstOrCreate(
            ['email' => 'consultor@simm.local'],
            [
                'name'     => 'Consultor Demo',
                'password' => Hash::make('simm2024'),
                'phone'    => '',
                'active'   => true,
            ]
        );
        $consultor->assignRole('consultor');
    }
}
