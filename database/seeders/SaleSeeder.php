<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::role('admin')->first();
        $vendedor = User::role('vendedor')->first();

        // Las ventas de ejemplo no descuentan stock ni crean movimientos.
        // El stock sembrado en el catálogo es el saldo actual.
        Sale::factory()->count(5)->create(['user_id' => $vendedor->id]);
        Sale::factory()->count(3)->create(['user_id' => $admin->id]);
    }
}
