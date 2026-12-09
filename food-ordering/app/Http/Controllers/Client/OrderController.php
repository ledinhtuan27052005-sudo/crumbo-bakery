<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()->orderByDesc('id');

        if (Auth::check() && !Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'ready_for_delivery') {
                $status = 'ready_to_ship';
            } elseif ($status === 'delivering') {
                $status = 'shipping';
            }
            $query->where('order_status', $status);
        }

        if ($request->filled('order_code')) {
            $query->where('order_code', 'like', '%' . trim($request->order_code) . '%');
        }

        $orders = $query->get();

        return view('client.orders.index', compact('orders'));
    }

    public function show(int $id): View
    {
        $order = Order::with(['items.food', 'items.options', 'statusHistories', 'payment'])->findOrFail($id);

        if (Auth::check() && !Auth::user()->isAdmin() && (int) $order->user_id !== (int) Auth::id()) {
            abort(403, 'Bạn không có quyền truy cập đơn hàng của tài khoản khác.');
        }

        return view('client.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin() && (int) $order->user_id !== (int) Auth::id()) {
            abort(403, 'Bạn không có quyền hủy đơn hàng của tài khoản khác.');
        }
        $validated = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:255'],
        ], [
            'cancel_reason.required' => 'Vui lòng nhập lý do hủy đơn hàng.',
        ]);

        if (!$order->canCustomerCancel()) {
            return back()->with('error', 'Đơn hàng đang được bếp chế biến hoặc đang giao nên không thể tự hủy.');
        }

        DB::transaction(function () use ($order, $validated) {
            $oldStatus = $order->order_status;
            $newPaymentStatus = $order->payment_status === 'paid' ? 'refund_pending' : $order->payment_status;

            $order->update([
                'order_status'   => 'cancelled',
                'payment_status' => $newPaymentStatus,
                'cancel_reason'  => $validated['cancel_reason'],
                'cancelled_by'   => 'customer',
            ]);

            if ($order->payment && $newPaymentStatus === 'refund_pending') {
                $order->payment->update([
                    'status' => 'refund_pending',
                    'note'   => 'Khách hủy đơn đã thanh toán -> Chờ cửa hàng hoàn tiền',
                ]);
            }

            if ($order->coupon && $order->coupon->used_count > 0) {
                $order->coupon->decrement('used_count');
            }
            CouponUsage::where('order_id', $order->id)->delete();

            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'old_status' => $oldStatus,
                'new_status' => 'cancelled',
                'note'       => 'Khách hàng hủy đơn: ' . $validated['cancel_reason'],
                'changed_by' => Auth::id() ?? $order->user_id,
                'created_at' => now(),
            ]);
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Đã hủy đơn hàng ' . $order->order_code . ' thành công.');
    }
}
