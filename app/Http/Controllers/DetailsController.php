<?php

namespace App\Http\Controllers;

use App\Models\clothes;
use App\Models\Home;





class DetailsController extends Controller
{
    public function show($id) {
    $cloth = clothes::findOrFail($id);
    return view('details.index', compact('cloth'));
    
}
}
