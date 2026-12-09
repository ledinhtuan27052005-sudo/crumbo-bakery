<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Food;
use App\Models\FoodOption;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public static function resolveCart(bool $seedDefaultIfEmpty = false): Cart
    {
        $userId = Auth::id();
        $sessionId = session()->getId();

        $cart = null;
        if ($userId) {
            $cart = Cart::with('items.food')->where('user_id', $userId)->first();
        }
        if (!$cart) {
            $cart = Cart::with('items.food')->where('session_id', $sessionId)->first();
        }
        if (!$cart) {
            $cart = Cart::create([
                'user_id'    => $userId,
                'session_id' => $sessionId,
            ]);
            $cart->setRelation('items', collect());
        } elseif ($userId && !$cart->user_id) {
            $cart->update(['user_id' => $userId]);
        }

        return $cart;
    }

    public static function mergeGuestCartToUser(string $guestSessionId, int $userId): void
    {
        $guestCart = Cart::with('items')
            ->where('session_id', $guestSessionId)
            ->whereNull('user_id')
            ->first();

        if (!$guestCart || $guestCart->items->isEmpty()) {
            return;
        }

        $userCart = Cart::with('items')->where('user_id', $userId)->first();
        if (!$userCart) {
            $guestCart->update(['user_id' => $userId]);
            return;
        }

        foreach ($guestCart->items as $gItem) {
            $gOptsJson = json_encode($gItem->selected_options ?? []);
            $match = $userCart->items->first(function ($uItem) use ($gItem, $gOptsJson) {
                return (int) $uItem->food_id === (int) $gItem->food_id
                    && (string) ($uItem->item_note ?? '') === (string) ($gItem->item_note ?? '')
                    && json_encode($uItem->selected_options ?? []) === $gOptsJson;
            });

            if ($match) {
                $match->update(['quantity' => $match->quantity + $gItem->quantity]);
                $gItem->delete();
            } else {
                $gItem->update(['cart_id' => $userCart->id]);
            }
        }

        $guestCart->delete();
    }

    public static function calculateTotals(Cart $cart): array
    {
        $subtotal = 0.0;
        $totalQty = 0;

        foreach ($cart->items as $item) {
            if (!$item->food) {
                continue;
            }
            $unitPrice = max(0.0, (float) $item->food->effectivePrice());
            $extra = 0.0;
            if (is_array($item->selected_options)) {
                foreach ($item->selected_options as $opt) {
                    $extra += max(0.0, (float) ($opt['extra_price'] ?? 0));
                }
            }
            $itemQty = max(0, (int) $item->quantity);
            $subtotal += ($unitPrice + $extra) * $itemQty;
            $totalQty += $itemQty;
        }

        $freeShippingMin = max(0.0, (float) StoreSetting::getValue('free_shipping_min', 180000));
        $defaultShippingFee = max(0.0, (float) StoreSetting::getValue('default_shipping_fee', 15000));

        $shippingFee = ($subtotal <= 0 || $subtotal >= $freeShippingMin) ? 0.0 : $defaultShippingFee;

        return [
            'subtotal'        => max(0.0, $subtotal),
            'totalQty'        => max(0, $totalQty),
            'shippingFee'     => max(0.0, $shippingFee),
            'freeShippingMin' => $freeShippingMin,
            'total'           => max(0.0, $subtotal + $shippingFee),
        ];
    }

    public function index(): View|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập tài khoản trước khi xem giỏ bánh ngọt.');
        }

        $cart = self::resolveCart(false);
        $totals = self::calculateTotals($cart);

        return view('client.cart.index', array_merge([
            'cart'      => $cart,
            'cartItems' => $cart->items,
        ], $totals));
    }

    public function add(Request $request): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập tài khoản trước khi thêm bánh vào giỏ hàng.');
        }

        $validated = $request->validate([
            'food_id'   => ['required', 'exists:foods,id'],
            'quantity'  => ['nullable', 'integer', 'min:1', 'max:50'],
            'item_note' => ['nullable', 'string', 'max:255'],
            'options'   => ['nullable', 'array'],
        ], [
            'quantity.integer' => 'Số lượng bánh phải là số nguyên hợp lệ.',
            'quantity.min'     => 'Số lượng bánh phải lớn hơn hoặc bằng 1.',
            'quantity.max'     => 'Số lượng tối đa cho mỗi lần thêm là 50 phần.',
        ]);

        $food = Food::findOrFail($validated['food_id']);
        if ($food->food_status !== 'available') {
            return back()->with('error', 'Món bánh "' . $food->name . '" hiện tạm hết hoặc ngừng phục vụ.');
        }

        $selectedOptions = [];
        if (!empty($validated['options'])) {
            $requestedOptionIds = array_values(array_unique(array_map('intval', array_filter($validated['options'], fn($v) => $v !== null && $v !== ''))));
            $dbOptions = FoodOption::where('food_id', $food->id)
                ->where('is_available', true)
                ->whereIn('id', $requestedOptionIds)
                ->orderBy('id')
                ->get();

            if ($dbOptions->count() !== count($requestedOptionIds)) {
                return back()->with('error', 'Tùy chọn bánh không hợp lệ hoặc không thuộc món bánh này.');
            }

            // Đảm bảo nhóm Kích cỡ / Size chỉ chọn tối đa 1 tùy chọn
            $seenSizeGroups = [];
            foreach ($dbOptions as $opt) {
                $grpLower = mb_strtolower(trim((string) $opt->option_group));
                if (str_contains($grpLower, 'size') || str_contains($grpLower, 'kích cỡ')) {
                    if (isset($seenSizeGroups[$grpLower])) {
                        return back()->with('error', 'Mỗi món bánh chỉ được chọn duy nhất 1 kích cỡ (Size).');
                    }
                    $seenSizeGroups[$grpLower] = true;
                }
                $selectedOptions[] = [
                    'id'          => (int) $opt->id,
                    'name'        => $opt->option_name,
                    'group'       => $opt->option_group,
                    'extra_price' => (float) $opt->extra_price,
                ];
            }
        }

        session()->forget('cart_cleared_by_user');
        $cart = self::resolveCart(false);
        $qty = (int) ($validated['quantity'] ?? 1);
        $note = trim((string) ($validated['item_note'] ?? '')) ?: null;

        $optionSignature = function ($opts): string {
            if (!is_array($opts) || empty($opts)) {
                return '';
            }
            $ids = array_map(fn($o) => (int) ($o['id'] ?? 0), $opts);
            sort($ids);
            return implode(',', $ids);
        };
        $incomingSig = $optionSignature($selectedOptions);

        $candidates = CartItem::where('cart_id', $cart->id)
            ->where('food_id', $food->id)
            ->where(function ($q) use ($note) {
                if ($note === null) {
                    $q->whereNull('item_note')->orWhere('item_note', '');
                } else {
                    $q->where('item_note', $note);
                }
            })
            ->get();

        $existing = $candidates->first(fn($c) => $optionSignature($c->selected_options) === $incomingSig);

        if ($existing) {
            $existing->update([
                'quantity' => min(50, $existing->quantity + $qty),
            ]);
        } else {
            CartItem::create([
                'cart_id'          => $cart->id,
                'food_id'          => $food->id,
                'quantity'         => $qty,
                'selected_options' => $selectedOptions,
                'item_note'        => $note,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Đã thêm "' . $food->name . '" vào giỏ bánh ngọt của bạn!');
    }

    public function updateBulk(Request $request): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập tài khoản trước khi cập nhật giỏ hàng.');
        }

        $request->validate([
            'quantities'   => ['nullable', 'array'],
            'quantities.*' => ['required', 'integer', 'min:0', 'max:50'],
            'item_notes'   => ['nullable', 'array'],
            'item_notes.*' => ['nullable', 'string', 'max:255'],
        ], [
            'quantities.*.integer' => 'Số lượng bánh phải là số nguyên hợp lệ.',
            'quantities.*.min'     => 'Số lượng bánh phải lớn hơn hoặc bằng 0.',
            'quantities.*.max'     => 'Số lượng tối đa cho mỗi món là 50.',
            'item_notes.*.max'     => 'Ghi chú cho từng món bánh không được vượt quá 255 ký tự.',
        ]);

        $cart = self::resolveCart(false);
        $quantities = $request->input('quantities', []);
        $notes = $request->input('item_notes', []);

        foreach ($quantities as $itemId => $qty) {
            $item = CartItem::where('cart_id', $cart->id)->where('id', (int) $itemId)->first();
            if ($item) {
                $newQty = (int) $qty;
                if ($newQty <= 0) {
                    $item->delete();
                    continue;
                }
                $item->update([
                    'quantity'  => min(50, $newQty),
                    'item_note' => isset($notes[$itemId]) ? (trim((string) $notes[$itemId]) ?: null) : $item->item_note,
                ]);
            }
        }

        if ($cart->items()->count() === 0) {
            session()->forget('applied_coupon_code');
        }

        return redirect()->route('cart.index')
            ->with('success', 'Đã cập nhật số lượng và ghi chú chế biến cho giỏ bánh!');
    }

    public function remove(int $item): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập tài khoản trước khi thao tác với giỏ hàng.');
        }

        $cart = self::resolveCart(false);
        CartItem::where('cart_id', $cart->id)->where('id', $item)->delete();

        if ($cart->items()->count() === 0) {
            session()->forget('applied_coupon_code');
        }

        return redirect()->route('cart.index')
            ->with('success', 'Đã xóa món bánh khỏi giỏ hàng.');
    }

    public function clear(): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập tài khoản trước khi thao tác với giỏ hàng.');
        }

        $cart = self::resolveCart(false);
        $cart->items()->delete();
        session()->forget('applied_coupon_code');

        return redirect()->route('cart.index')
            ->with('success', 'Đã làm trống toàn bộ giỏ bánh ngọt.');
    }
}
