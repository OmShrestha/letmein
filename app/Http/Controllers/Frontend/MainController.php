<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function homepage() {
        return view('frontend.homepage');
    }
    
    public function about() {
        return view('frontend.about');
    }
}