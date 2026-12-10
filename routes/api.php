<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SaleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SupplierController;

Route::get('/health', function () {
    return response()->json([
        'app' => 'TiendaApp',
        'status' => 'ok',
    ]);
});

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('suppliers', SupplierController::class)
    ->middleware('permission:manage-suppliers,sanctum');
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/dashboard/summary', [DashboardController::class, 'summary']);

    // Lectura del catálogo: cualquier usuario autenticado (el vendedor necesita
    // los productos para armar una venta). Escritura: manage-products.
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::post('/categories', [CategoryController::class, 'store'])->middleware('permission:manage-products,sanctum');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->middleware('permission:manage-products,sanctum');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->middleware('permission:manage-products,sanctum');

    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::post('/products', [ProductController::class, 'store'])->middleware('permission:manage-products,sanctum');
    Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('permission:manage-products,sanctum');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('permission:manage-products,sanctum');

    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/customers/{customer}', [CustomerController::class, 'show']);
    Route::post('/customers', [CustomerController::class, 'store']);
    Route::put('/customers/{customer}', [CustomerController::class, 'update']);
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy']);

    Route::get('/sales', [SaleController::class, 'index'])->middleware('permission:view-own-sales,sanctum');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->middleware('permission:view-own-sales,sanctum');
    Route::post('/sales', [SaleController::class, 'store'])->middleware('permission:create-sale,sanctum');
});
