<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        if ($order->order_status !== 'completed') {
            return back()->with('error', 'Bạn chỉ có thể đánh giá chất lượng bánh sau khi đơn hàng đã Hoàn thành.');
        }

        $validated = $request->validate([
            'food_id' => ['required', 'exists:foods,id'],
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá (1–5 sao).',
        ]);

        $userId = Auth::id() ?? $order->user_id;

        Review::updateOrCreate(
            [
                'user_id'  => $userId,
                'order_id' => $order->id,
                'food_id'  => $validated['food_id'],
            ],
            [
                'rating'  => (int) $validated['rating'],
                'comment' => $validated['comment'] ?? 'Bánh tươi ngon, đóng gói rất chỉn chu!',
                'status'  => 'visible',
            ]
        );

        return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá ' . $validated['rating'] . ' sao cho món bánh của CRUMBO!');
    }
}
