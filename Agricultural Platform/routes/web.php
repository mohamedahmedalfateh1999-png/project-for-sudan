<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - المنصة الوطنية لتتبع وربط المنتجات الزراعية
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', function () {
    return view('products.index');
})->name('products.index');

Route::get('/products/{id}', function ($id) {
    return view('products.show', ['id' => $id]);
})->name('products.show');

Route::get('/map', function () {
    return view('map.index');
})->name('map.index');

Route::get('/prices', function () {
    return view('prices.index');
})->name('prices.index');

Route::get('/ministry/dashboard', function () {
    return view('ministry.dashboard');
})->name('ministry.dashboard');

Route::get('/company/dashboard', function () {
    return view('company.dashboard');
})->name('company.dashboard');

Route::get('/reports', function () {
    return view('reports.index');
})->name('reports.index');
