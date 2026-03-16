<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()->orderBy('name')->get();
        $featuredProducts = Product::query()->latest()->take(8)->get();
        $promotions = Promotion::query()->active()->latest()->take(3)->get();

        return view('home', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'promotions' => $promotions,
        ]);
    }
}
