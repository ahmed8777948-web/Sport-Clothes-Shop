<?php

namespace App\Http\Controllers;

use App\Models\clothes;
use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClothesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clothes = clothes::all();
        return view('clothes.index', compact('clothes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = category::all();
        return view('clothes.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);
        $image = $request->file('image')?->store('clothes', 'public');
        clothes::create([

            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $image,
        ]);
        session()->flash('success', 'Clothes created successfully.');
        return redirect()->route('clothes.index');
    }

    /**
     * Display the specified resource.
     */
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(clothes $clothes)
    {
        $categories = category::all();
        return view('clothes.edit', compact('clothes', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, clothes $clothes)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($clothes->image);
            $image = $request->file('image')->store('clothes', 'public');
        }

        $clothes->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $image ?? $clothes->image,
        ]);

        session()->flash('success', 'Clothes updated successfully.');
        return redirect()->route('clothes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(clothes $clothes)
    {
        Storage::disk('public')->delete($clothes->image);
        $clothes->delete();
        session()->flash('success', 'Clothes deleted successfully.');
        return redirect()->route('clothes.index');
    }
}
