<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    /**
     * El admin ve todas las ventas. Quien solo tiene view-own-sales
     * (el vendedor) ve únicamente las que registró.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Sale::query()
            ->with($this->relations())
            ->orderByDesc('fecha')
            ->orderByDesc('id');

        if (! $request->user()->hasAnyRole(['admin', 'almacenista'])) {
    $query->where('user_id', $request->user()->id); 
    }

        return response()->json($query->get());
    }

    public function show(Request $request, Sale $sale): JsonResponse
    {
        $this->assertCanView($request, $sale);

        return response()->json($sale->load($this->relations()));
    }

    /**
     * Confirma la venta solo si cada producto tiene stock suficiente.
     * Si falta stock, no se guarda nada y se informa el disponible.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $sale = DB::transaction(function () use ($data, $request) {
            $lines = [];
            $total = 0;

            foreach ($data['items'] as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['cantidad']) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente para {$product->nombre}. Disponible: {$product->stock}, solicitado: {$item['cantidad']}.",
                    ]);
                }

                $product->decrement('stock', $item['cantidad']);

                $lines[] = [
                    'product' => $product,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $product->precio,
                ];
                $total += $item['cantidad'] * $product->precio;
            }

            $sale = Sale::create([
                'user_id' => $request->user()->id,
                'customer_id' => $data['customer_id'],
                'fecha' => now()->toDateString(),
                'total' => round($total, 2),
                'estado' => 'completada',
            ]);

            foreach ($lines as $line) {
                $sale->items()->create([
                    'product_id' => $line['product']->id,
                    'cantidad' => $line['cantidad'],
                    'precio_unitario' => $line['precio_unitario'],
                ]);

                StockMovement::create([
                    'product_id' => $line['product']->id,
                    'tipo' => 'salida',
                    'cantidad' => $line['cantidad'],
                    'motivo' => 'Venta #'.$sale->id,
                    'fecha' => $sale->fecha,
                ]);
            }

            return $sale;
        });

        return response()->json($sale->load($this->relations()), 201);
    }

   private function assertCanView(Request $request, Sale $sale): void
   {
    if (! $request->user()->hasAnyRole(['admin', 'almacenista']) && $sale->user_id !== $request->user()->id) {
        abort(403, 'No puedes ver esta venta.');
    } 
    }

    private function relations(): array
    {
        return [
            'customer:id,nombre',
            'user:id,name',
            'items.product:id,nombre,sku',
        ];
    }
}
