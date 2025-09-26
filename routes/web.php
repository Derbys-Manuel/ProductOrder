<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('/products', [ProductController::class, 'records']);
Route::post('/products/store', [ProductController::class, 'store']);
Route::post('/products/{product}', [ProductController::class, 'update']); 
Route::delete('/products/{product}', [ProductController::class, 'destroy']);



Route::get('/categories',[CategoryController::class, 'records']);
Route::post('/categories/store',[CategoryController::class, 'store']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::get('/categories/{id}/products', [CategoryController::class, 'getProducts']);




Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
