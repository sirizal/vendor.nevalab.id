<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\VendorCatalogController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/vendors', [VendorCatalogController::class, 'index'])->name('vendors');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('product');
Route::get('/vendors/{slug}', [VendorController::class, 'show'])->name('vendor');
Route::get('/request', [RequestController::class, 'index'])->name('request.form');
Route::post('/request', [RequestController::class, 'store'])->name('request.store');
Route::get('/request/success', [RequestController::class, 'success'])->name('request.success');
