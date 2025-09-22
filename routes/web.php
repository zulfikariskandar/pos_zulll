<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CustomersController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/categories', [CategoriesController::class, 'index'])->name('category.index');
Route::get('/categories/create', [CategoriesController::class, 'create'])->name('category.create');
Route::post('/categories', [CategoriesController::class, 'store'])->name('category.store');
Route::get('/categories/{id}/edit', [CategoriesController::class, 'edit'])->name('category.edit');
Route::put('/categories/{id}', [CategoriesController::class, 'update'])->name('category.update');
Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])->name('category.destroy');

Route::get('/customers', [CustomersController::class, 'index'])->name('customer.index');
Route::get('/customers/create', [CustomersController::class, 'create'])->name('customer.create');
Route::post('/customers', [CustomersController::class, 'store'])->name('customer.store');
Route::get('/customers/{id}/edit', [CustomersController::class, 'edit'])->name('customer.edit');
Route::put('/customers/{id}', [CustomersController::class, 'update'])->name('customer.update');
Route::delete('/customers/{id}', [CustomersController::class, 'destroy'])->name('customer.destroy');