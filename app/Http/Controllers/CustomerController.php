<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
class CustomerController extends Controller
{
    //
    public function Index() {
        // $customers = Customer::all();
        // return view('customers', compact('customers'));   
    }

    public function Store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);
    }
}
