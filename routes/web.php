<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//    return view('products.index');
// });

Route::resource('products', ProductController::class);
Route::get('api/products', [ProductController::class, 'apiData'])->name('products.api');

Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('api/categories', [CategoryController::class, 'apiData'])->name('categories.api');

Route::resource('members', MemberController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('api/members', [MemberController::class, 'apiData'])->name('members.api');

Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('api/users', [UserController::class, 'apiData'])->name('users.api');
