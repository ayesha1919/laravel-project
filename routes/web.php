<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\advance;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TestingTypeController;
use App\Http\Controllers\TesterController;
use App\Http\Controllers\Auth\LoginController;





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Advance Search
    Route::get('/search', [advance::class, 'search'])->name('tests.search');
    Route::post('/search-results', [advance::class, 'searchResults'])->name('tests.searchResults');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Tests
    Route::get('/tests', [TestController::class, 'index'])->name('tests.index');
    Route::get('/tests/create', [TestController::class, 'create'])->name('tests.create');
    Route::post('/tests', [TestController::class, 'store'])->name('tests.store');
    Route::get('/tests/{id}/edit', [TestController::class, 'edit'])->name('tests.edit');
    Route::put('/tests/{id}', [TestController::class, 'update'])->name('tests.update');
    Route::delete('/tests/{id}', [TestController::class, 'destroy'])->name('tests.destroy');

    // Testing Types
    Route::get('/testing-types', [TestingTypeController::class, 'index'])->name('testing-types.index');
    Route::get('/testing-types/create', [TestingTypeController::class, 'create'])->name('testing-types.create');
    Route::post('/testing-types', [TestingTypeController::class, 'store'])->name('testing-types.store');
    Route::get('/testing-types/{id}/edit', [TestingTypeController::class, 'edit'])->name('testing-types.edit');
    Route::put('/testing-types/{id}', [TestingTypeController::class, 'update'])->name('testing-types.update');
    Route::delete('/testing-types/{id}', [TestingTypeController::class, 'destroy'])->name('testing-types.destroy');

    // Testers
    Route::get('/testers', [TesterController::class, 'index'])->name('testers');
    Route::get('/testers/create', [TesterController::class, 'create'])->name('testers.create');
    Route::post('/testers', [TesterController::class, 'store'])->name('testers.store');
    Route::get('/testers/{id}/edit', [TesterController::class, 'edit'])->name('testers.edit');
    Route::put('/testers/{id}', [TesterController::class, 'update'])->name('testers.update');
    Route::delete('/testers/{id}', [TesterController::class, 'destroy'])->name('testers.destroy');
});

//login

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
