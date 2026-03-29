<?php

namespace App\Http\Controllers;

use App\Models\cart;
use App\Models\jewelry;
use Illuminate\Http\Request;



class CartController extends Controller

{


    public function increase($id)
    {
        $item = Cart::findOrFail($id);
        $item->quantity += 1;
        $item->save();

        return back();
    }

    public function decrease($id)
    {
        $item = Cart::findOrFail($id);

        if ($item->quantity > 1) {
            $item->quantity -= 1;
            $item->save();
        }

        return back();
    }
    public function addToCart($id)
    {
        $cartItem = Cart::where('jewelry_id', $id)->first();

        if ($cartItem) {
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            Cart::create([
                'jewelry_id' => $id,
                'quantity' => 1
            ]);
        }

        return redirect()->route('home')->with('success', 'Product added to cart!');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {




        $cartItems = Cart::with('jewelry')->get();
        return view('cart.index', compact('cartItems'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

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
    public function show(cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cartItem = Cart::findOrFail($id);
        $cartItem->delete();

        return redirect()->back();
    }
}
