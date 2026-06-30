<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
// product model

Route::resource('products', ProductController::class);
//addToCart cart-item-controller
Route::post('/cart/{id}',[CartItemController::class,'addToCart']);
// user cart items
Route::get('/user_cart_items',function(){
return view('products.user_cart_items');
})->name('cartItems');
//increaseQuantity
Route::post('/increaseQuantity/{cartItem}',[CartItemController::class,'increaseQuantity']);
// reduce quantity of cart items
Route::post('/reduceQuantity/{cartItem}',[CartItemController::class,'reduceQuantity']);
//remove item from cart
Route::post('/removeItem/{cartItem}',[CartItemController::class,'removeItem']);
