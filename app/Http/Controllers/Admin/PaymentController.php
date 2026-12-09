<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function confirmRefund(Request $request, Order $order): RedirectResponse
    {
        if ($order->order_status === 'cancelled' && $order->payment_status !== 'refund_pending') {
            return back()->with('error', 'Không thể xác nhận hoàn tiền hoặc thu tiền cho đơn hàng đã hủy chưa thu tiền.');
        }

        if ($order->payment_status === 'refunded') {
            return back()->with('error', 'Đơn hàng ' . $order->order_code . ' đã được hoàn tiền trước đó.');
        }

        if ($order->payment_status === 'paid') {
            return back()->with('error', 'Đơn hàng ' . $order->order_code . ' đã ở trạng thái Đã thanh toán.');
        }

        if (!in_array($order->payment_status, ['refund_pending', 'unpaid'], true)) {
            return back()->with('error', 'Trạng thái thanh toán hiện tại không hợp lệ để đối soát.');
        }

        $defaultNote = $order->payment_status === 'refund_pending'
            ? 'Đã chuyển khoản hoàn tiền thành công cho khách hàng'
            : 'Đã xác nhận thu tiền đơn hàng';
        $refundNote = trim((string) $request->input('refund_note', $defaultNote));
        if ($refundNote === '') {
            $refundNote = $defaultNote;
        }
        if (mb_strlen($refundNote) > 255) {
            return back()->with('error', 'Ghi chú đối soát / hoàn tiền không được vượt quá 255 ký tự.');
        }

        DB::transaction(function () use ($order, $refundNote) {
            $newPayStatus = $order->payment_status === 'refund_pending' ? 'refunded' : 'paid';

            $order->update([
                'payment_status' => $newPayStatus,
            ]);

            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => $order->payment_method,
                    'amount'         => $order->total_amount,
                    'status'         => $newPayStatus,
                    'confirmed_at'   => now(),
                    'note'           => $refundNote,
                ]
            );

            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'old_status' => $order->order_status,
                'new_status' => $order->order_status,
                'note'       => \Illuminate\Support\Str::limit('Đối soát thanh toán (' . strtoupper($newPayStatus) . '): ' . $refundNote, 255, ''),
                'changed_by' => Auth::id() ?? 1,
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Đã đối soát và cập nhật trạng thái thanh toán đơn ' . $order->order_code . ' thành công!');
    }
}
