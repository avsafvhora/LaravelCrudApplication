<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::prefix('products')->group(function(){
Route::get('/',[ProductController::class,'index'])->name('Product.index');
Route::post('/list',[ProductController::class,'getProducts'])->name('Product.list');
Route::get('/create',[ProductController::class,'create'])->name('Product.create');
Route::post('/submit',[ProductController::class,'submit'])->name('Product.submit');
Route::get('/edit',[ProductController::class,'edit'])->name('Product.edit');

});

