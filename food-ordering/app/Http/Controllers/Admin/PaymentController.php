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
        $refundNote = trim((string) $request->input('refund_note', 'Đã hoàn tiền thành công cho khách hàng'));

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
                'note'       => 'Đối soát thanh toán (' . strtoupper($newPayStatus) . '): ' . $refundNote,
                'changed_by' => Auth::id() ?? 1,
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Đã đối soát và cập nhật trạng thái thanh toán đơn ' . $order->order_code . ' thành công!');
    }
}
