<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    //
    public function Index() {
        // $orders = Order::all();
        return view('orders');   
    }

    public function Store(Request $request) {
        // dd($request->all());
        $request->validate([
            'customer_id' => 'required|exists:customer,id',
            'customer_name' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'order_date' => 'required|date',
            'shipping_address' => 'required|string|max:255',
            'note' => 'nullable|string|max:255',
            'product_id' => 'required|exists:product,id',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|numeric',
            // 'price' => 'required|numeric',
        ]);
        dd($request->all());
        // $order = Order::create($request->all());
        // return redirect()->route('orders.index');
        
    }
}
