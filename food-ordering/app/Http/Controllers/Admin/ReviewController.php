<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::with(['user', 'food'])->orderByDesc('id')->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleStatus(Request $request, Review $review): RedirectResponse
    {
        if ($request->filled('admin_reply') && $request->input('action_type') === 'reply') {
            $reply = trim((string) $request->input('admin_reply'));
            $baseComment = preg_replace('/\s*\[Phản hồi từ CRUMBO:.*\]$/u', '', (string) $review->comment);
            $review->update([
                'comment' => $baseComment . ' [Phản hồi từ CRUMBO: ' . $reply . ']',
            ]);
            return back()->with('success', 'Đã lưu phản hồi của tiệm bánh cho đánh giá #' . $review->id . '!');
        }

        $newStatus = $review->status === 'visible' ? 'hidden' : 'visible';
        $review->update(['status' => $newStatus]);

        return back()->with(
            'success',
            $newStatus === 'visible'
                ? 'Đã hiển thị đánh giá #' . $review->id . ' trên trang chi tiết bánh.'
                : 'Đã ẩn đánh giá #' . $review->id . ' khỏi trang khách hàng.'
        );
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá thành công.');
    }
}
