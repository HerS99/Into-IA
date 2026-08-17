<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\GenerateProductReviewController;


Route::get('/', function () {return view('home'); })->name('home');



Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::post('/product-review' , GenerateProductReviewController::class);