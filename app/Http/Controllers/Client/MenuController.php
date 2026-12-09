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

        $priceRangeWarning = null;
        $minPriceVal = ($request->filled('min_price') && is_numeric($request->min_price))
            ? max(0, (float) $request->min_price)
            : null;
        $maxPriceVal = ($request->filled('max_price') && is_numeric($request->max_price))
            ? max(0, (float) $request->max_price)
            : null;

        if ($minPriceVal !== null && $maxPriceVal !== null && $minPriceVal > $maxPriceVal) {
            $priceRangeWarning = 'Khoảng giá không hợp lệ: "Giá từ" (' . number_format($minPriceVal, 0, ',', '.') . 'đ) lớn hơn "Giá tối đa" (' . number_format($maxPriceVal, 0, ',', '.') . 'đ). Vui lòng nhập lại.';
        }

        if ($minPriceVal !== null) {
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [$minPriceVal]);
        }
        if ($maxPriceVal !== null) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [$maxPriceVal]);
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

        return view('client.menu.index', compact('categories', 'foods', 'priceRangeWarning'));
    }

    public function show(string $slug): View
    {
        $food = Food::with([
            'category',
            'options',
            'images',
            'reviews' => fn($q) => $q->where('status', 'visible')->with('user')->latest(),
        ])->where('slug', $slug)->firstOrFail();

        $relatedFoods = Food::where('category_id', $food->category_id)
            ->where('id', '!=', $food->id)
            ->take(6)
            ->get();

        return view('client.menu.show', compact('food', 'relatedFoods'));
    }
}
