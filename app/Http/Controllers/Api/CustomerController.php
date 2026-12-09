<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Customer::query()->orderBy('nombre')->get());
    }

    public function show(Customer $customer): JsonResponse
    {
        return response()->json($customer);
    }

    public function store(Request $request): JsonResponse
    {
        $customer = Customer::create($this->validated($request));

        return response()->json($customer, 201);
    }

    public function update(Request $request, Customer $customer): JsonResponse
    {
        $customer->update($this->validated($request, $customer));

        return response()->json($customer);
    }

    public function destroy(Customer $customer): JsonResponse
    {
        if ($customer->sales()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el cliente porque tiene ventas asociadas.',
            ], 422);
        }

        $customer->delete();

        return response()->json(['message' => 'Cliente eliminado.']);
    }

    private function validated(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('customers', 'email')->ignore($customer)],
            'telefono' => ['nullable', 'string', 'max:30'],
        ]);
    }
}
