<?php

namespace App\Http\Controllers;

use App\Models\jewelry;
use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JewelryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jewelries = Jewelry::all();
        return view('jewelries.index', compact('jewelries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = category::all();
        return view('jewelries.create', compact('categories'));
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
        $image = $request->file('image')?->store('jewelries', 'public');
        Jewelry::create([

            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $image,
        ]);
        session()->flash('success', 'Jewelry created successfully.');
        return redirect()->route('jewelries.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(jewelry $jewelry)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(jewelry $jewelry)
    {
        $categories = category::all();
        return view('jewelries.edit', compact('jewelry', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, jewelry $jewelry)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($jewelry->image);
            $image = $request->file('image')->store('jewelries', 'public');
        }

        $jewelry->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $image ?? $jewelry->image,
        ]);

        session()->flash('success', 'Jewelry updated successfully.');
        return redirect()->route('jewelries.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(jewelry $jewelry)
    {
        Storage::disk('public')->delete($jewelry->image);
        $jewelry->delete();
        session()->flash('success', 'Jewelry deleted successfully.');
        return redirect()->route('jewelries.index');
    }
}
