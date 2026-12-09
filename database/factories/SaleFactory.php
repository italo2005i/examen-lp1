<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    protected $model = Sale::class;

    public function definition(): array
    {
        $sellerId = User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', ['admin', 'vendedor']))
            ->inRandomOrder()
            ->value('id');

        return [
            'user_id' => $sellerId ?? User::factory(),
            'customer_id' => Customer::query()->inRandomOrder()->value('id') ?? Customer::factory(),
            // Mes en curso. No hay historial de meses anteriores en los datos base.
            'fecha' => fake()->dateTimeBetween(now()->startOfMonth(), now())->format('Y-m-d'),
            'total' => 0,
            'estado' => 'completada',
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Sale $sale) {
            if ($sale->items()->exists()) {
                return;
            }

            $items = SaleItem::factory()
                ->count(fake()->numberBetween(1, 3))
                ->create(['sale_id' => $sale->id]);

            $sale->update([
                'total' => round($items->sum(fn (SaleItem $item) => $item->cantidad * $item->precio_unitario), 2),
            ]);
        });
    }
}
