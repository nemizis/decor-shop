<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $featured   = Product::where('is_featured', true)->with('category')->take(8)->get();
        $promotions = Promotion::active()->take(3)->get();
        $reviews    = Review::where('status', 'approved')->with('user', 'product')->latest()->take(3)->get();

        return view('home', compact('featured', 'promotions', 'reviews'));
    }
}
