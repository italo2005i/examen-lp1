<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Totales del tablero. El agrupado por mes se hace en PHP para que
     * funcione igual en SQLite y en MySQL.
     */
    public function summary(): JsonResponse
    {
        $start = now()->startOfMonth()->subMonths(11);

        $sales = Sale::query()
            ->where('estado', 'completada')
            ->whereDate('fecha', '>=', $start->toDateString())
            ->get(['fecha', 'total']);

        $byMonth = $sales->groupBy(fn (Sale $sale) => $sale->fecha->format('Y-m'));

        $series = collect(range(0, 11))->map(function (int $offset) use ($start, $byMonth) {
            $month = $start->copy()->addMonths($offset);
            $key = $month->format('Y-m');

            return [
                'month' => $key,
                'label' => $month->locale('es')->isoFormat('MMM YYYY'),
                'total' => round((float) ($byMonth->get($key)?->sum('total') ?? 0), 2),
            ];
        })->values();

        $monthTotal = Sale::query()
            ->where('estado', 'completada')
            ->whereDate('fecha', '>=', now()->startOfMonth()->toDateString())
            ->whereDate('fecha', '<=', now()->endOfMonth()->toDateString())
            ->sum('total');

        return response()->json([
            'month_sales_total' => round((float) $monthTotal, 2),
            'products_count' => Product::query()->count(),
            'low_stock_products' => Product::query()
                ->stockBajo()
                ->with('category:id,nombre')
                ->orderBy('stock')
                ->get(),
            'sales_by_month' => $series,
        ]);
    }
}
