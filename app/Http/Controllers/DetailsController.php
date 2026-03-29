<?php

namespace App\Http\Controllers;

use App\Models\jewelry;
use App\Models\Home;





class DetailsController extends Controller
{
    public function show($id) {
    $jewelry = Jewelry::findOrFail($id);
    return view('details.index', compact('jewelry'));
    
}
}
