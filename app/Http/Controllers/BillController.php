<?php

namespace App\Http\Controllers;

use App\Models\bill;
use Illuminate\Http\Request;
use App\Models\bill_items;
use App\Models\Cart;

class BillController extends Controller
{
    public function checkout(Request $request)
{
    try {

        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $cartItems = Cart::with('clothes')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Cart is empty!');
        }

        $total = 0;

        foreach ($cartItems as $item) {
            $total += $item->clothes->price * $item->quantity;
        }

        $bill = bill::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'total_price' => $total,
        ]);

        foreach ($cartItems as $item) {
            bill_items::create([
                'bill_id' => $bill->id,
                'clothes_id' => $item->clothes_id,
                'quantity' => $item->quantity,
                'price' => $item->clothes->price,
            ]);
        }

        Cart::truncate();

        return redirect('/home')->with('success', 'Order placed successfully 🎉');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Please fill all required fields');
    }
}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(bill $bill)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(bill $bill)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, bill $bill)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(bill $bill)
    {
        //
    }
}
