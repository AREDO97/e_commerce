<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\VideoController;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\StudentController;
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
// check out page
Route::get('/checkout',function(){
return view('products.checkout');
})->name('checkout');
// check out routes 
Route::resource('orders', OrderController::class);
// admin order processing processOrders

Route::get('/customer_orders',[OrderController::class,'processOrders'])->middleware('auth')
->name('customer_orders');

// user profile route
Route::get('/user_profile',[ProfileController::class,'index'])->name('user_profile');
// submit profile
Route::post('post_user_profile',[ProfileController::class,'profile'])
->name('post_profile');
// view user profile
Route::get('/view_profile',[ProfileController::class,'userProfile'])->name('view_profile');
//profile.user_update
Route::get('/update_user_profile',function(){
return view('profile.user_update');
})->name('update_profile');

// updateProfile 
Route::post('updateProfile/{profile}',[ProfileController::class,'updateProfile'])
->name('updated_profile');
// all users
Route::get('/all_users',[ProfileController::class,'allUsers'])
->name('allUsers');

// message routes
Route::resource('messages',MessageController::class);
// videos
Route::resource('videos',VideoController::class);
// students
Route::resource('students',StudentController::class);
//payment routes
use App\Http\Controllers\PesapalController;

Route::get('/pesapal/token', [PesapalController::class, 'token']);

//ipn route
Route::get('/pesapal/ipn/register',[PesapalController::class,'registerIPN']);
// call back
use Illuminate\Http\Request;

Route::match(['GET', 'POST'], '/pesapal/ipn', [PesapalController::class, 'ipn']);

Route::get('/pesapal/pay/{order}', [PesapalController::class, 'pay'])->name('pay');

// callback url route
Route::get('/pesapal/callback', [PesapalController::class, 'callback']);