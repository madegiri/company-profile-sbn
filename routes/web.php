<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [AboutController::class, 'index'])->name('about');

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
// Harus sebelum /produk/{brand}/{category}, kalau tidak "detail" dianggap slug brand.
Route::get('/produk/detail/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/produk/{brand:slug}', [ProductController::class, 'brand'])->name('products.brand');
Route::get('/produk/{brand:slug}/{category:slug}', [ProductController::class, 'category'])
    ->scopeBindings()
    ->name('products.category');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('news.show');

Route::view('/kontak', 'public.contact')->name('contact');
