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
Route::post('/store',[ProductController::class,'store'])->name('Product.store');
Route::get('/edit/{product}',[ProductController::class,'edit'])->name('Product.edit');
Route::patch('/{product}',[ProductController::class,'update'])->name('Product.update');
Route::delete('delete/{product}',[ProductController::class,'destroy'])->name('Product.delete');

Route::post('/check-name',[ProductController::class,'checkName'])->name('check-name');
Route::post('/check-sku',[ProductController::class,'checkSku'])->name('check-sku');

});

