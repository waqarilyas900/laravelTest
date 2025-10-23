<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
class CustomerController extends Controller
{
    //
    public function Index() {
        $customers = Customer::all();
        // dd($customers);
        return view('customers', compact('customers'));   
    }

    public function Store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|string|max:100',
            'address' => 'required|string|max:100',
        ]);
        // dd($request->all());
        try {
            $customer = Customer::create($request->all());
            return redirect()->route('customers.index');
        } catch (\Exception $e) {
            return redirect()->route('customers.index')->with('error', 'Failed to create customer');
        }
    }

    public function getCustomer() {
        $customers = Customer::all();
        // dd($customers);
        return response()->json($customers);
    }
}

