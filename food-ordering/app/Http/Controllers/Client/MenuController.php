<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount('foods')
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->get();

        $query = Food::with('category');

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', '%' . $kw . '%')
                  ->orWhere('description', 'like', '%' . $kw . '%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [(float) $request->min_price]);
        }
        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [(float) $request->max_price]);
        }

        if ($request->price_range === 'under_60') {
            $query->whereRaw('COALESCE(sale_price, price) < 60000');
        } elseif ($request->price_range === '60_100') {
            $query->whereRaw('COALESCE(sale_price, price) BETWEEN 60000 AND 100000');
        } elseif ($request->price_range === 'over_100') {
            $query->whereRaw('COALESCE(sale_price, price) > 100000');
        }

        if ($request->sort === 'price_asc') {
            $query->orderByRaw('COALESCE(sale_price, price) ASC');
        } elseif ($request->sort === 'price_desc') {
            $query->orderByRaw('COALESCE(sale_price, price) DESC');
        } elseif ($request->sort === 'newest') {
            $query->orderByDesc('id');
        } else {
            $query->orderByDesc('is_featured')->orderBy('id');
        }

        $foods = $query->get();

        return view('client.menu.index', compact('categories', 'foods'));
    }

    public function show(string $slug): View
    {
        $food = Food::with([
            'category',
            'options',
            'images',
            'reviews' => fn($q) => $q->where('status', 'visible')->with('user')->latest(),
        ])->where('slug', $slug)->first()
            ?? Food::with(['category', 'options', 'images', 'reviews.user'])->firstOrFail();

        $relatedFoods = Food::where('category_id', $food->category_id)
            ->where('id', '!=', $food->id)
            ->take(6)
            ->get();

        return view('client.menu.show', compact('food', 'relatedFoods'));
    }
}
