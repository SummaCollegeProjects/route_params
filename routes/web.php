<?php

use Illuminate\Support\Facades\Route;

Route::get(uri: '/', action: function () {
    return view('home');
});

Route::get(uri: '/categories/{category}/products', action: function ($category) {
    return view('category_products', ['category' => $category]);
});