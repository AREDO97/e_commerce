<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Order_item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //customer orders
        return view('orders.customer');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // Calculate total price
    $total_price = 0;

    foreach (auth()->user()->cart_items as $item) {
        $total_price += $item->quantity * $item->product->current_price;
    }

    // STEP 2: Create the order and keep it
    $order = Order::create([
        'user_id'          => auth()->user()->id,
        'pick_up_location' => $request->pick_up_location,
        'contact'          => $request->contact,
        'order_notes'      => $request->order_notes,
        'total_price'      => $total_price,
    ]);

    // Create one order_item for every cart item
    foreach (auth()->user()->cart_items as $item) {

        Order_item::create([
            'order_id'   => $order->id,
            'product_id' => $item->product->id,
            'quantity'   => $item->quantity,
            'price'      => $item->product->current_price,
        ]);

    }

    // STEP 4: Clear the cart
    foreach (auth()->user()->cart_items as $item) {
        $item->delete();
    }
    
    return redirect()->route('pay',$order->id);
}



    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        // update order
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Order $order)
    {
        // update order as ready for pick up 
if($order->status=='pending'){

 $order->status='Ready for pick up';
    $order->save();
      return redirect()->back()
        ->with('success', 'Order marked has ready for pic up');

}
   
else{

       // update order as completed
    $order->status='completed';
    $order->save();
      return redirect()->back()
        ->with('success', 'Order marked as completed');

}

    

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // delete order
        $order->delete();
        return redirect()->route('orders.index')
        ->with('success','order deleted');
    }

    //admins processing orders
    public function processOrders()
    {
       $orders=Order::all();
       return view('orders.admin',compact('orders')); 
    }

public function pay(Order $order)
{


}

}
