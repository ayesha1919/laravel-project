<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/






Route::get('/search', [TestController::class, 'search'])->name('tests.search');


Route::post('/search-results', [TestController::class, 'searchResults'])->name('tests.searchResults');







Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products.store', [ProductController::class, 'store'])->name('products.store');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

