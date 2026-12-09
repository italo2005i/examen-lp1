<?php

use App\Support\ContactTopics;
use Illuminate\Support\Facades\Route;

// Las pantallas son Blade. Los datos no viajan en la vista: el navegador
// los pide a la API local, en este mismo servidor (/api).
Route::view('/', 'landing');
Route::view('/login', 'login');
Route::get('/contacto', function () {
    return view('contact', [
        'topics' => ContactTopics::OPTIONS,
        'turnstileSiteKey' => config('services.turnstile.site'),
    ]);
});
Route::view('/dashboard', 'dashboard');
Route::view('/productos', 'products', ['permission' => 'manage-products']);
Route::view('/categorias', 'categories', ['permission' => 'manage-products']);
Route::view('/ventas', 'sales', ['permission' => 'view-own-sales']);
