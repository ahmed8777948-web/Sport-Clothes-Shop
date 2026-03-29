<?php

namespace App\Http\Controllers;
use App\Models\Jewelry;

use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index() { 
    $jewelries = Jewelry::all(); 
    return view('Home.home', compact('jewelries'));

   
}

}
