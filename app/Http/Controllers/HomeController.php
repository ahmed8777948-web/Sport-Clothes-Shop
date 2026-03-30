<?php

namespace App\Http\Controllers;
use App\Models\clothes;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index() { 
    $clothes = clothes::all(); 
    return view('Home.home', compact('clothes'));

   
}

}
