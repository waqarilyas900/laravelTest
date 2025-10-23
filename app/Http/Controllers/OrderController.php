<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    //
    public function Index() {
        // $orders = Order::all();
        // return view('orders', compact('orders'));   
    }

    public function Store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);
    }
}
