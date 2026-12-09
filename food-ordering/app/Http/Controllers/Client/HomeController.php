<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Food;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('foods')
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->get();

        $foods = Food::with('category')->get();

        $featuredFoods = Food::with('category')
            ->where('is_featured', true)
            ->orderBy('category_id')
            ->take(8)
            ->get();

        $newFoods = Food::with('category')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $coupons = Coupon::where('status', 'active')
            ->take(3)
            ->get();

        return view('client.home', compact(
            'categories',
            'foods',
            'featuredFoods',
            'newFoods',
            'coupons'
        ));
    }
}
