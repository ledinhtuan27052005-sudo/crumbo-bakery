<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemOption;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập tài khoản trước khi tiến hành thanh toán đặt bánh.');
        }

        $cart = CartController::resolveCart(false);
        if ($cart->items->isEmpty()) {
            return redirect()->route('menu.index')
                ->with('error', 'Giỏ bánh của bạn đang trống. Vui lòng chọn món bánh trước khi thanh toán.');
        }

        $unavailableItem = $cart->items->first(fn($item) => !$item->food || $item->food->food_status !== 'available');
        if ($unavailableItem) {
            $cakeName = $unavailableItem->food ? $unavailableItem->food->name : 'một món bánh';
            return redirect()->route('cart.index')
                ->with('error', 'Món bánh "' . $cakeName . '" hiện tạm hết hoặc ngừng phục vụ. Vui lòng xóa món này khỏi giỏ trước khi thanh toán.');
        }

        $user = Auth::user();
        $addresses = Address::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->get();

        $totals = CartController::calculateTotals($cart);
        $subtotal = $totals['subtotal'];
        $shippingFee = $totals['shippingFee'];

        $couponCode = session('applied_coupon_code');
        $coupon = $couponCode ? Coupon::where('code', strtoupper($couponCode))->first() : null;
        if ($coupon && $coupon->hasUserUsed($user->id)) {
            session()->forget('applied_coupon_code');
            $coupon = null;
        }
        $discountAmount = ($coupon && $coupon->isValid($subtotal))
            ? $coupon->calculateDiscount($subtotal)
            : 0.0;

        $totalAmount = max(0, $subtotal + $shippingFee - $discountAmount);

        return view('client.checkout.create', [
            'user'           => $user,
            'addresses'      => $addresses,
            'cartItems'      => $cart->items,
            'subtotal'       => $subtotal,
            'shippingFee'    => $shippingFee,
            'discountAmount' => $discountAmount,
            'totalAmount'    => $totalAmount,
            'appliedCoupon'  => $coupon,
        ]);
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập tài khoản trước khi áp dụng mã giảm giá.');
        }

        $preserveInput = $request->only([
            'address_id',
            'receiver_name',
            'receiver_phone',
            'shipping_address',
            'delivery_time_type',
            'scheduled_at',
            'order_note',
            'payment_method',
        ]);

        $code = strtoupper(trim((string) $request->input('coupon_code')));
        if (!$code) {
            session()->forget('applied_coupon_code');
            return back()->withInput($preserveInput)->with('error', 'Vui lòng nhập mã giảm giá.');
        }

        $cart = CartController::resolveCart(false);
        $totals = CartController::calculateTotals($cart);
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon || !$coupon->isValid($totals['subtotal'])) {
            return back()->withInput($preserveInput)->with('error', 'Mã giảm giá "' . $code . '" không hợp lệ hoặc đơn hàng chưa đạt mức tối thiểu.');
        }

        if (Auth::check() && $coupon->hasUserUsed(Auth::id())) {
            session()->forget('applied_coupon_code');
            return back()->withInput($preserveInput)->with('error', 'Bạn đã sử dụng mã giảm giá "' . $coupon->code . '" trước đó (mỗi tài khoản chỉ dùng tối đa 1 lần).');
        }

        session(['applied_coupon_code' => $coupon->code]);
        $discount = $coupon->calculateDiscount($totals['subtotal']);

        return back()->withInput($preserveInput)->with('success', 'Đã áp dụng mã "' . $coupon->code . '" — Giảm ngay ' . number_format($discount, 0, ',', '.') . 'đ!');
    }

    public function store(Request $request): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập tài khoản trước khi đặt bánh.');
        }

        if (StoreSetting::getValue('is_temporarily_closed', '0') === '1') {
            return back()->with('error', 'Tiệm bánh CRUMBO hiện đang tạm nghỉ nhận đơn do quá tải bếp bánh. Mong quý khách thông cảm!');
        }

        $openTime = StoreSetting::getValue('open_time', '07:30');
        $closeTime = StoreSetting::getValue('close_time', '22:00');
        $nowTime = now()->format('H:i');
        if ($request->input('delivery_time_type', 'immediate') === 'immediate' && ($nowTime < $openTime || $nowTime > $closeTime)) {
            return back()->withInput()->with('error', "Hiện tại ($nowTime) đang ngoài khung giờ giao bánh ngay ($openTime - $closeTime). Vui lòng chọn hình thức 'Hẹn giờ nhận bánh'!");
        }

        $validated = $request->validate([
            'receiver_name'      => ['required', 'string', 'max:120'],
            'receiver_phone'     => ['required', 'regex:/^0[0-9]{9,10}$/'],
            'shipping_address'   => ['required', 'string', 'max:255'],
            'delivery_time_type' => ['required', Rule::in(['immediate', 'scheduled'])],
            'scheduled_at'       => ['nullable', 'required_if:delivery_time_type,scheduled', 'date', 'after:now'],
            'order_note'         => ['nullable', 'string', 'max:500'],
            'payment_method'     => ['required', Rule::in(['cod', 'vnpay', 'momo'])],
            'coupon_code'        => ['nullable', 'string', 'max:50'],
        ], [
            'receiver_name.required'    => 'Vui lòng nhập họ tên người nhận bánh.',
            'receiver_phone.required'   => 'Vui lòng nhập số điện thoại người nhận.',
            'receiver_phone.regex'      => 'Số điện thoại không đúng định dạng.',
            'shipping_address.required' => 'Vui lòng nhập địa chỉ giao bánh chi tiết.',
            'scheduled_at.required_if'  => 'Vui lòng chọn khung giờ hẹn giao bánh.',
            'scheduled_at.after'        => 'Khung giờ hẹn giao bánh phải ở thời điểm trong tương lai.',
        ]);

        $user = Auth::user();
        $cart = CartController::resolveCart(false);

        if ($cart->items->isEmpty()) {
            return redirect()->route('menu.index')
                ->with('error', 'Giỏ bánh của bạn đang trống.');
        }

        $unavailableItem = $cart->items->first(fn($item) => !$item->food || $item->food->food_status !== 'available');
        if ($unavailableItem) {
            $cakeName = $unavailableItem->food ? $unavailableItem->food->name : 'một món bánh';
            return redirect()->route('cart.index')
                ->with('error', 'Món bánh "' . $cakeName . '" hiện tạm hết hoặc ngừng phục vụ. Vui lòng xóa món này khỏi giỏ trước khi đặt hàng.');
        }

        $totals = CartController::calculateTotals($cart);
        $subtotal = $totals['subtotal'];
        $shippingFee = $totals['shippingFee'];

        $couponCode = strtoupper(trim((string) ($validated['coupon_code'] ?? session('applied_coupon_code', ''))));
        $coupon = $couponCode !== '' ? Coupon::where('code', $couponCode)->first() : null;
        if ($couponCode !== '') {
            if (!$coupon || !$coupon->isValid($subtotal)) {
                session()->forget('applied_coupon_code');
                return back()->withInput()->with('error', 'Mã giảm giá "' . $couponCode . '" không hợp lệ, đã hết lượt hoặc đơn hàng chưa đạt mức tối thiểu.');
            }
            if ($coupon->hasUserUsed($user->id)) {
                session()->forget('applied_coupon_code');
                return back()->withInput()->with('error', 'Bạn đã sử dụng mã giảm giá "' . $coupon->code . '" trước đó (mỗi tài khoản chỉ dùng tối đa 1 lần).');
            }
        }
        $discountAmount = ($coupon && $coupon->isValid($subtotal))
            ? $coupon->calculateDiscount($subtotal)
            : 0.0;

        $totalAmount = max(0, $subtotal + $shippingFee - $discountAmount);

        $order = DB::transaction(function () use (
            $user,
            $cart,
            $validated,
            $subtotal,
            $shippingFee,
            $discountAmount,
            $totalAmount,
            $coupon
        ) {
            $nextNumber = Order::count() + 1;
            $orderCode = 'ORD-' . now()->format('Ymd') . '-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            while (Order::where('order_code', $orderCode)->exists()) {
                $nextNumber++;
                $orderCode = 'ORD-' . now()->format('Ymd') . '-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            }

            $isOnlineMethod = in_array($validated['payment_method'], ['vnpay', 'momo'], true);

            $newOrder = Order::create([
                'order_code'       => $orderCode,
                'user_id'          => $user->id,
                'coupon_id'        => ($coupon && $discountAmount > 0) ? $coupon->id : null,
                'recipient_name'   => $validated['receiver_name'],
                'phone'            => $validated['receiver_phone'],
                'delivery_address' => $validated['shipping_address'],
                'delivery_type'    => $validated['delivery_time_type'],
                'delivery_time'    => ($validated['delivery_time_type'] === 'scheduled' && !empty($validated['scheduled_at']))
                    ? $validated['scheduled_at']
                    : null,
                'order_note'       => $validated['order_note'] ?? null,
                'subtotal'         => $subtotal,
                'shipping_fee'     => $shippingFee,
                'discount_amount'  => $discountAmount,
                'total_amount'     => $totalAmount,
                'payment_method'   => $validated['payment_method'],
                'payment_status'   => 'unpaid',
                'order_status'     => 'pending',
            ]);

            foreach ($cart->items as $cItem) {
                $food = $cItem->food;
                if (!$food) {
                    continue;
                }
                $extra = 0.0;
                if (is_array($cItem->selected_options)) {
                    foreach ($cItem->selected_options as $opt) {
                        $extra += (float) ($opt['extra_price'] ?? 0);
                    }
                }
                $unitPrice = $food->effectivePrice() + $extra;
                $lineTotal = $unitPrice * $cItem->quantity;

                $orderItem = OrderItem::create([
                    'order_id'   => $newOrder->id,
                    'food_id'    => $food->id,
                    'food_name'  => $food->name,
                    'price'      => $unitPrice,
                    'quantity'   => $cItem->quantity,
                    'note'       => $cItem->item_note,
                    'line_total' => $lineTotal,
                ]);

                if (is_array($cItem->selected_options)) {
                    foreach ($cItem->selected_options as $opt) {
                        OrderItemOption::create([
                            'order_item_id' => $orderItem->id,
                            'option_group'  => $opt['group'] ?? 'Tùy chọn',
                            'option_name'   => $opt['name'] ?? 'Phụ kiện',
                            'extra_price'   => (float) ($opt['extra_price'] ?? 0),
                        ]);
                    }
                }
            }

            OrderStatusHistory::create([
                'order_id'   => $newOrder->id,
                'old_status' => null,
                'new_status' => 'pending',
                'note'       => 'Khách hàng đặt đơn bánh mới (' . strtoupper($validated['payment_method']) . ')',
                'changed_by' => $user->id,
                'created_at' => now(),
            ]);

            Payment::create([
                'order_id'         => $newOrder->id,
                'payment_method'   => $validated['payment_method'],
                'amount'           => $totalAmount,
                'transaction_code' => null,
                'status'           => 'unpaid',
                'paid_at'          => null,
                'confirmed_at'     => null,
                'note'             => $isOnlineMethod
                    ? 'Đang chờ khách hàng xác nhận thanh toán trực tuyến qua ' . strtoupper($validated['payment_method'])
                    : 'Thu tiền mặt khi giao bánh (COD)',
            ]);

            if ($coupon && $discountAmount > 0) {
                $coupon->increment('used_count');
                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'user_id'   => $user->id,
                    'order_id'  => $newOrder->id,
                    'used_at'   => now(),
                ]);
            }

            $cart->items()->delete();
            session(['cart_cleared_by_user' => true]);
            session()->forget('applied_coupon_code');

            return $newOrder;
        });

        // Gửi Email xác nhận đơn hàng tự động (bọc try-catch an toàn nếu môi trường local chưa bật SMTP)
        try {
            if (!empty($user->email)) {
                $mailHtml = '<h2>Xác nhận đơn hàng ' . e($order->order_code) . ' — CRUMBO Patisserie</h2>'
                    . '<p>Xin chào <strong>' . e($order->recipient_name) . '</strong>,</p>'
                    . '<p>Cảm ơn bạn đã đặt bánh tại CRUMBO. Tổng thanh toán: <strong>' . number_format($order->total_amount, 0, ',', '.') . 'đ</strong> (' . strtoupper($order->payment_method) . ').</p>'
                    . '<p>Địa chỉ giao: ' . e($order->delivery_address) . '</p>';
                Mail::html($mailHtml, function ($message) use ($user, $order) {
                    $message->to($user->email, $user->full_name)
                        ->subject('[CRUMBO] Xác nhận đơn đặt bánh #' . $order->order_code);
                });
            }
        } catch (\Throwable $e) {
            Log::info('Không thể kết nối SMTP để gửi mail đơn ' . $order->order_code . ': ' . $e->getMessage());
        }

        if (in_array($validated['payment_method'], ['vnpay', 'momo'], true)) {
            return redirect()->route('payment.vnpay', $order->id);
        }

        return redirect()->route('orders.success', $order->id)
            ->with('success', 'Đặt bánh thành công! Mã đơn hàng của bạn là: ' . $order->order_code);
    }

    private function authorizeOrderAccess(Order $order): void
    {
        if (!Auth::check()) {
            abort(403, 'Vui lòng đăng nhập để xem thông tin đơn hàng.');
        }

        if (!Auth::user()->isAdmin() && (int) $order->user_id !== (int) Auth::id()) {
            abort(403, 'Bạn không có quyền truy cập đơn hàng của tài khoản khác.');
        }
    }

    public function vnpayGateway(Order $order): View|RedirectResponse
    {
        $this->authorizeOrderAccess($order);

        if ($order->order_status === 'cancelled') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Đơn hàng ' . $order->order_code . ' đã bị hủy, không thể tiếp tục thanh toán.');
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.success', $order->id)
                ->with('success', 'Đơn hàng ' . $order->order_code . ' đã được thanh toán thành công trước đó.');
        }

        return view('client.orders.vnpay', compact('order'));
    }

    public function vnpayReturn(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrderAccess($order);

        if ($order->order_status === 'cancelled') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Đơn hàng ' . $order->order_code . ' đã bị hủy, không thể xác nhận thanh toán.');
        }

        $responseCode = (string) $request->input('vnp_ResponseCode', '00');

        if ($responseCode === '00') {
            if ($order->payment_status !== 'paid') {
                $txCode = ($order->payment && $order->payment->transaction_code)
                    ? $order->payment->transaction_code
                    : ('VNP' . now()->format('His') . rand(100, 999));

                $order->update(['payment_status' => 'paid']);
                if ($order->payment) {
                    $order->payment->update([
                        'status'           => 'paid',
                        'transaction_code' => $txCode,
                        'paid_at'          => now(),
                        'confirmed_at'     => now(),
                        'note'             => 'Khách hàng hoàn tất thanh toán qua cổng VNPay / QR Sandbox (' . $txCode . ')',
                    ]);
                }
                OrderStatusHistory::create([
                    'order_id'   => $order->id,
                    'old_status' => $order->order_status,
                    'new_status' => $order->order_status,
                    'note'       => 'Thanh toán trực tuyến VNPay thành công (Mã GD: ' . $txCode . ')',
                    'changed_by' => Auth::id() ?? $order->user_id,
                    'created_at' => now(),
                ]);
            }

            return redirect()->route('orders.success', $order->id)
                ->with('success', 'Thanh toán trực tuyến VNPay thành công cho đơn hàng ' . $order->order_code . '!');
        }

        $order->update(['payment_status' => 'unpaid']);
        if ($order->payment) {
            $order->payment->update([
                'status' => 'unpaid',
                'note'   => 'Khách hàng tạm hoãn thanh toán VNPay -> Giữ trạng thái Chưa thanh toán',
            ]);
        }

        return redirect()->route('orders.success', $order->id)
            ->with('error', 'Giao dịch trực tuyến chưa hoàn tất. Đơn hàng ' . $order->order_code . ' được giữ ở trạng thái Chưa thanh toán.');
    }

    public function success(int $id): View
    {
        $order = Order::with(['items.options', 'user', 'payment'])->findOrFail($id);
        $this->authorizeOrderAccess($order);

        return view('client.orders.success', compact('order'));
    }
}
