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

    public static function calculateTotals(Cart $cart): array
    {
        $subtotal = 0.0;
        $totalQty = 0;

        foreach ($cart->items as $item) {
            if (!$item->food) {
                continue;
            }
            $unitPrice = $item->food->effectivePrice();
            $extra = 0.0;
            if (is_array($item->selected_options)) {
                foreach ($item->selected_options as $opt) {
                    $extra += (float) ($opt['extra_price'] ?? 0);
                }
            }
            $subtotal += ($unitPrice + $extra) * $item->quantity;
            $totalQty += $item->quantity;
        }

        $freeShippingMin = (float) StoreSetting::getValue('free_shipping_min', 180000);
        $defaultShippingFee = (float) StoreSetting::getValue('default_shipping_fee', 15000);

        $shippingFee = ($subtotal <= 0 || $subtotal >= $freeShippingMin) ? 0.0 : $defaultShippingFee;

        return [
            'subtotal'        => $subtotal,
            'totalQty'        => $totalQty,
            'shippingFee'     => $shippingFee,
            'freeShippingMin' => $freeShippingMin,
            'total'           => $subtotal + $shippingFee,
        ];
    }

    public function index(): View
    {
        $cart = self::resolveCart(false);
        $totals = self::calculateTotals($cart);

        return view('client.cart.index', array_merge([
            'cart'      => $cart,
            'cartItems' => $cart->items,
        ], $totals));
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'food_id'   => ['required', 'exists:foods,id'],
            'quantity'  => ['nullable', 'integer', 'min:1', 'max:50'],
            'item_note' => ['nullable', 'string', 'max:255'],
            'options'   => ['nullable', 'array'],
        ]);

        $food = Food::findOrFail($validated['food_id']);
        if ($food->food_status !== 'available') {
            return back()->with('error', 'Món bánh "' . $food->name . '" hiện tạm hết hoặc ngừng phục vụ.');
        }

        $selectedOptions = [];
        if (!empty($validated['options'])) {
            $dbOptions = FoodOption::whereIn('id', $validated['options'])->get();
            foreach ($dbOptions as $opt) {
                $selectedOptions[] = [
                    'id'          => $opt->id,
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

        $existing = CartItem::where('cart_id', $cart->id)
            ->where('food_id', $food->id)
            ->where('item_note', $note)
            ->first();

        if ($existing) {
            $existing->update([
                'quantity'         => $existing->quantity + $qty,
                'selected_options' => !empty($selectedOptions) ? $selectedOptions : $existing->selected_options,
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
        $quantities = $request->input('quantities', []);
        $notes = $request->input('item_notes', []);

        foreach ($quantities as $itemId => $qty) {
            $item = CartItem::find($itemId);
            if ($item) {
                $newQty = max(1, (int) $qty);
                $item->update([
                    'quantity'  => $newQty,
                    'item_note' => isset($notes[$itemId]) ? trim((string) $notes[$itemId]) : $item->item_note,
                ]);
            }
        }

        return redirect()->route('cart.index')
            ->with('success', 'Đã cập nhật số lượng và ghi chú chế biến cho giỏ bánh!');
    }

    public function remove(int $item): RedirectResponse
    {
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
        $cart = self::resolveCart(false);
        $cart->items()->delete();
        session()->forget('applied_coupon_code');

        return redirect()->route('cart.index')
            ->with('success', 'Đã làm trống toàn bộ giỏ bánh ngọt.');
    }
}
