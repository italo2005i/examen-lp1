<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nombre' => 'Abarrotes', 'descripcion' => 'Alimentos secos y despensa básica.'],
            ['nombre' => 'Bebidas', 'descripcion' => 'Aguas, jugos y gaseosas.'],
            ['nombre' => 'Limpieza', 'descripcion' => 'Productos de aseo para el hogar.'],
        ];

        foreach ($categories as $category) {
            Category::factory()->create($category);
        }

        $products = [
            ['nombre' => 'Arroz extra 1 kg', 'sku' => 'ARR-001', 'categoria' => 'Abarrotes', 'precio' => 4.50, 'costo' => 2.80, 'stock' => 48, 'stock_minimo' => 12],
            ['nombre' => 'Frijol negro 1 kg', 'sku' => 'FRI-001', 'categoria' => 'Abarrotes', 'precio' => 6.20, 'costo' => 3.40, 'stock' => 6, 'stock_minimo' => 12],
            ['nombre' => 'Aceite vegetal 900 ml', 'sku' => 'ACE-001', 'categoria' => 'Abarrotes', 'precio' => 9.90, 'costo' => 6.10, 'stock' => 30, 'stock_minimo' => 8],
            ['nombre' => 'Azúcar rubia 1 kg', 'sku' => 'AZU-001', 'categoria' => 'Abarrotes', 'precio' => 3.80, 'costo' => 2.20, 'stock' => 4, 'stock_minimo' => 10],
            ['nombre' => 'Agua mineral 1.5 L', 'sku' => 'AGU-001', 'categoria' => 'Bebidas', 'precio' => 1.50, 'costo' => 0.70, 'stock' => 64, 'stock_minimo' => 18],
            ['nombre' => 'Gaseosa cola 2 L', 'sku' => 'GAS-001', 'categoria' => 'Bebidas', 'precio' => 3.40, 'costo' => 1.90, 'stock' => 22, 'stock_minimo' => 12],
            ['nombre' => 'Jugo de naranja 1 L', 'sku' => 'JUG-001', 'categoria' => 'Bebidas', 'precio' => 4.80, 'costo' => 2.50, 'stock' => 3, 'stock_minimo' => 8],
            ['nombre' => 'Detergente en polvo 1 kg', 'sku' => 'DET-001', 'categoria' => 'Limpieza', 'precio' => 12.50, 'costo' => 7.40, 'stock' => 26, 'stock_minimo' => 6],
            ['nombre' => 'Jabón líquido 1 L', 'sku' => 'JAB-001', 'categoria' => 'Limpieza', 'precio' => 8.90, 'costo' => 4.60, 'stock' => 16, 'stock_minimo' => 6],
            ['nombre' => 'Papel higiénico 4 rollos', 'sku' => 'PAP-001', 'categoria' => 'Limpieza', 'precio' => 7.40, 'costo' => 4.10, 'stock' => 34, 'stock_minimo' => 10],
        ];

        foreach ($products as $product) {
            $categoryName = $product['categoria'];
            unset($product['categoria']);

            Product::factory()->create([
                ...$product,
                'categoria_id' => Category::query()->where('nombre', $categoryName)->value('id'),
            ]);
        }
    }
}
