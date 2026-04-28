<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('home');
});

Route::get('/hello', function () {
    return "Hello Laravel Developer!";
});

Route::get('/home', [PageController::class, 'home']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::get('/admin/users', [UserController::class, 'index']);
    Route::get('/admin/users/edit/{id}', [UserController::class, 'edit']);
    Route::post('/admin/users/update/{id}', [UserController::class, 'update']);

    Route::get('/products', [ProductController::class, 'index']);

    Route::get('/product', function () {
        return view('product');
    });

    Route::post('/product/store', [ProductController::class, 'store']);

    Route::get('/product/edit/{id}', [ProductController::class, 'edit']);
    Route::post('/product/update/{id}', [ProductController::class, 'update']);

    Route::get('/product/delete/{id}', [ProductController::class, 'destroy']);

});

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    });

    Route::get('/products/view', [ProductController::class, 'index']);

});