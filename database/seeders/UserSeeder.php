<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@ecommerce.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('123456'),
                'role' => 'admin',
            ]
        );

        // Usuário comum (você)
        User::updateOrCreate(
            ['email' => 'nayara@example.com'],
            [
                'name' => 'Nayara Mota',
                'password' => Hash::make('123456'),
                'role' => 'user',
            ]
        );
    }
}
