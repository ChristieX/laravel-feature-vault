<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoriesController;

Route::view('products/add','products/add');
Route::resource('products', ProductController::class);
Route::resource('categories', CategoriesController::class);

Route::get('/', function () {
    return redirect()->route('categories.index');
});



