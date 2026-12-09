<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Ana Ríos', 'email' => 'admin@tiendaapp.test', 'role' => 'admin'],
            ['name' => 'Luis Paredes', 'email' => 'vendedor@tiendaapp.test', 'role' => 'vendedor'],
            ['name' => 'Marta Quispe', 'email' => 'almacenista@tiendaapp.test', 'role' => 'almacenista'],
        ];

        foreach ($users as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => 'password',
            ]);

            $user->assignRole($data['role']);
        }
    }
}
