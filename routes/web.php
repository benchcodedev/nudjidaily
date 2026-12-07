<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ResourceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Nudji Daily Public Routes (English — Frontend Only, No DB / No Admin)
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/how-to-use', [PageController::class, 'howToUse'])->name('how-to-use');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/lifestyle', [PageController::class, 'lifestyle'])->name('lifestyle');

Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/resources/{slug}', [ResourceController::class, 'show'])->name('resources.show');

Route::get('/reviews', [PageController::class, 'reviews'])->name('reviews');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('legal.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('legal.terms');

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Redirects from Previous Indonesian URLs (keeps bookmarks working)
|--------------------------------------------------------------------------
*/
Route::redirect('/tentang', '/about');
Route::redirect('/cara-pakai', '/how-to-use');
Route::redirect('/produk', '/products');
Route::redirect('/produk/mix-rasa', '/products/mix-pack');
Route::redirect('/produk/{slug}', '/products/{slug}');
Route::redirect('/kisah', '/lifestyle');
Route::redirect('/ulasan', '/reviews');
Route::redirect('/kontak', '/contact');
Route::redirect('/kebijakan-privasi', '/privacy-policy');
Route::redirect('/syarat-ketentuan', '/terms');
