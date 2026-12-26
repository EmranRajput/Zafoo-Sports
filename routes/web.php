<?php

use App\Support\ProductPortfolio;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/custom-services', 'custom-services')->name('custom-services');
Route::view('/products', 'products.index')->name('products.index');
Route::get('/products/{slug}', static function (string $slug) {
    $product = config('products')[$slug] ?? abort(404);

    $designs = ProductPortfolio::forCategory($slug);

    return view('products.show', compact('slug', 'product', 'designs'));
})->name('products.show');
Route::get('/products/{slug}/{design}', static function (string $slug, string $design) {
    $product = config('products')[$slug] ?? abort(404);
    $design = ProductPortfolio::forCategory($slug)[$design] ?? abort(404);

    return view('products.show', compact('slug', 'product', 'design'));
})->name('products.design');

Route::get('/sitemap.xml', static fn () => response()
    ->view('sitemap')
    ->header('Content-Type', 'application/xml; charset=UTF-8'));
