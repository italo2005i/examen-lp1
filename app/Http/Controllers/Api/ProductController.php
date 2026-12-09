<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::query()
            ->with('category:id,nombre')
            ->orderBy('nombre')
            ->get();

        return response()->json($products);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product->load('category:id,nombre'));
    }

    public function store(Request $request): JsonResponse
    {
        $product = Product::create($this->validated($request));

        return response()->json($product->load('category:id,nombre'), 201);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $product->update($this->validated($request, $product));

        return response()->json($product->load('category:id,nombre'));
    }

    public function destroy(Product $product): JsonResponse
    {
        if ($product->saleItems()->exists() || $product->stockMovements()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el producto porque tiene ventas o movimientos de stock.',
            ], 422);
        }

        $product->delete();

        return response()->json(['message' => 'Producto eliminado.']);
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($product)],
            'categoria_id' => ['required', 'integer', 'exists:categories,id'],
            'precio' => ['required', 'numeric', 'min:0'],
            'costo' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
        ]);
    }
}
