<?php

namespace App\Http\Controllers;
use App\Models\Cart_item;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CartItemController extends Controller
{
    // add item to cart
    public function addToCart($id)
    {
    $product=Product::findOrFail($id);
    Cart_item::create([
    'user_id'=>auth()->user()->id,
    'product_id'=>$product->id
    ]);
return redirect()->route('products.index')->with('success','product added to cart');

    }
    // cart items increase quantity
    public function increaseQuantity(Cart_item $cartItem)
    {
    $cartItem->quantity++;
    $cartItem->save();
    return redirect()->route('cartItems');
    
    }
    // reduce quantity of cart items
     public function reduceQuantity(Cart_item $cartItem)
    {
    if($cartItem->quantity>1){
    $cartItem->quantity--;
    $cartItem->save();
    }
   else{
   $cartItem->delete(); 
   }
    return redirect()->route('cartItems');
    
    }
// remove item from cart

public function removeItem(Cart_item $cartItem)
   {
    $cartItem->delete();   
    return redirect()->route('cartItems');
   } 

    
    
}
