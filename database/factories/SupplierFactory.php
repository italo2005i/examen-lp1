<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->company(),
            'contacto' => fake()->name(),
            'telefono' => fake()->numerify('9########'),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}