<?php

namespace App\Http\Controllers\Admin;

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

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('order_code', 'like', '%' . $kw . '%')
                  ->orWhere('recipient_name', 'like', '%' . $kw . '%')
                  ->orWhere('phone', 'like', '%' . $kw . '%');
            });
        }

        if ($request->filled('order_status')) {
            $query->where('order_status', $request->order_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function kanban(): View
    {
        $orders = Order::with('items')->orderByDesc('id')->get();

        return view('admin.orders.kanban', compact('orders'));
    }

    public function show(int $id): View
    {
        $order = Order::with(['items.food', 'items.options', 'statusHistories', 'payment'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $toStatus = (string) $request->input('to_status');
        if ($toStatus === 'ready_for_delivery') {
            $toStatus = 'ready_to_ship';
        } elseif ($toStatus === 'delivering') {
            $toStatus = 'shipping';
        }

        $allowedStatuses = ['pending', 'confirmed', 'preparing', 'ready_to_ship', 'shipping', 'completed', 'cancelled'];
        if (!in_array($toStatus, $allowedStatuses, true)) {
            return back()->with('error', 'Trạng thái đơn hàng mục tiêu không hợp lệ.');
        }

        if (in_array($order->order_status, ['completed', 'cancelled'], true)) {
            return back()->with('error', 'Đơn hàng đã ở trạng thái kết thúc (' . $order->order_status . '), không thể chuyển đổi thêm.');
        }

        $stepRank = [
            'pending'       => 1,
            'confirmed'     => 2,
            'preparing'     => 3,
            'ready_to_ship' => 4,
            'shipping'      => 5,
            'completed'     => 6,
        ];

        if ($toStatus !== 'cancelled') {
            $currentRank = $stepRank[$order->order_status] ?? 0;
            $targetRank = $stepRank[$toStatus] ?? 0;
            if ($targetRank <= $currentRank) {
                return back()->with('error', 'Không thể lùi hoặc giữ nguyên trạng thái đơn hàng (hiện đang ở "' . $order->order_status . '").');
            }
        }

        $note = trim((string) $request->input('note', ''));
        if (mb_strlen($note) > 255) {
            return back()->with('error', 'Ghi chú / lý do xử lý không được vượt quá 255 ký tự.');
        }
        if ($toStatus === 'cancelled' && $note === '') {
            return back()->with('error', 'Vui lòng nhập lý do hủy / từ chối đơn hàng.');
        }

        DB::transaction(function () use ($order, $toStatus, $note) {
            $oldStatus = $order->order_status;
            $paymentStatus = $order->payment_status;

            if ($toStatus === 'completed') {
                $paymentStatus = 'paid';
            } elseif ($toStatus === 'cancelled' && $paymentStatus === 'paid') {
                $paymentStatus = 'refund_pending';
            }

            $order->update([
                'order_status'   => $toStatus,
                'payment_status' => $paymentStatus,
                'cancel_reason'  => $toStatus === 'cancelled' ? $note : $order->cancel_reason,
                'cancelled_by'   => $toStatus === 'cancelled' ? 'admin' : $order->cancelled_by,
            ]);

            if ($order->payment) {
                $order->payment->update([
                    'status'       => $paymentStatus,
                    'paid_at'      => ($paymentStatus === 'paid' && !$order->payment->paid_at) ? now() : $order->payment->paid_at,
                    'confirmed_at' => ($paymentStatus === 'paid' && !$order->payment->confirmed_at) ? now() : $order->payment->confirmed_at,
                ]);
            }

            if ($toStatus === 'cancelled') {
                if ($order->coupon && $order->coupon->used_count > 0) {
                    $order->coupon->decrement('used_count');
                }
                CouponUsage::where('order_id', $order->id)->delete();
            }

            $statusLabels = config('food_ordering.order_statuses');
            $defaultNote = 'Chuyển trạng thái sang: ' . ($statusLabels[$toStatus] ?? $toStatus);

            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'old_status' => $oldStatus,
                'new_status' => $toStatus,
                'note'       => $note !== '' ? $note : $defaultNote,
                'changed_by' => Auth::id() ?? 1,
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Đã cập nhật trạng thái đơn hàng ' . $order->order_code . ' sang "' . $toStatus . '" và lưu nhật ký!');
    }

    public function invoice(int $id): View
    {
        $order = Order::with(['items.food', 'items.options'])->findOrFail($id);

        return view('admin.orders.invoice', compact('order'));
    }
}
