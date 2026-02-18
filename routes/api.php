<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::get('product', [ProductController::class, 'index'])->name('product.index');
Route::post('product', [ProductController::class,'store'])->name('product.store');
Route::get('product/{id}', [ProductController::class,'getById'])->name('product.getById');
Route::delete('product/{id}', [ProductController::class,'destroy'])->name('product.destroy');
Route::put('product/{id}', [ProductController::class,'update'])->name('product.update');