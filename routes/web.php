<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;


use Illuminate\Support\Facades\Route;

Route::get('/hello', function () {
    return ('Hello Laravel');
});

Route::get('/home', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
