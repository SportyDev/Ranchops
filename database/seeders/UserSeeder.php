<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrador RanchOps',
                'email' => 'admin@ranchops.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Dra. Laura Hernández',
                'email' => 'laura.hernandez@ranchops.com',
                'role' => 'veterinario',
            ],
            [
                'name' => 'Dr. Miguel Salazar',
                'email' => 'miguel.salazar@ranchops.com',
                'role' => 'veterinario',
            ],
            [
                'name' => 'José Manuel García',
                'email' => 'jose.garcia@ranchops.com',
                'role' => 'vaquero',
            ],
            [
                'name' => 'Pedro Ramírez',
                'email' => 'pedro.ramirez@ranchops.com',
                'role' => 'vaquero',
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                ]
            );
        }
    }
}
