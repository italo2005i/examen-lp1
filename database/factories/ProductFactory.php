<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $precio = fake()->randomFloat(2, 2, 40);

        return [
            'nombre' => ucfirst(fake()->words(3, true)),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####??')),
            'categoria_id' => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            'precio' => $precio,
            'costo' => round($precio * fake()->randomFloat(2, 0.4, 0.75), 2),
            'stock' => fake()->numberBetween(20, 90),
            'stock_minimo' => fake()->numberBetween(5, 15),
        ];
    }

    public function lowStock(): static
    {
        return $this->state(function () {
            $minimo = fake()->numberBetween(8, 20);

            return [
                'stock_minimo' => $minimo,
                'stock' => fake()->numberBetween(0, $minimo - 1),
            ];
        });
    }
}
