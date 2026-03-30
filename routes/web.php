<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\DetailsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\JewelryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ClothesController;

Route::post('/cart/increase/{id}', [CartController::class, 'increase'])->name('cart.increase');
Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');

Route::post('/checkout', [BillController::class, 'checkout'])->name('checkout');

Route::get('/cart/add/{id}', [CartController::class, 'addToCart']);

Route::get("/home", [HomeController::class, "index"])->name("home");
Route::get("/categories", [CategoryController::class, "index"])->name("categories.index");
Route::get("/cart", [CartController::class, "index"])->name("cart.index");
Route::get('/details/{id}', [DetailsController::class, 'show']);
Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('clothes', ClothesController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
