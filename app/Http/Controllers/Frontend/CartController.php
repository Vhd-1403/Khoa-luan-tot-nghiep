<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

use App\Models\Coupon;
use Carbon\Carbon;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Session::get('cart', []);
        $subtotal = collect($cartItems)->sum(function ($item) {
            return ($item['sale_price'] ?? $item['price']) * $item['quantity'];
        });

        // Get shipping fee from settings
        $settings = \App\Models\Setting::all()->pluck('key_value', 'key_name')->all();
        $shippingFee = (float)($settings['shipping_fee'] ?? 0);

        // Get coupon from session
        $discountAmount = 0;
        $coupon = Session::get('coupon');
        if ($coupon) {
            if ($coupon['type'] == 'fixed') {
                $discountAmount = (float)$coupon['value'];
            } else {
                $discountAmount = ($subtotal * (float)$coupon['value']) / 100;
            }
        }

        $total = $subtotal + $shippingFee - $discountAmount;
        if ($total < 0) $total = 0;

        // Fetch related products for upselling
        $relatedProducts = \App\Models\Product::with(['variants', 'brand'])
            ->where('status', 1)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('frontend.cart.index', compact('cartItems', 'subtotal', 'shippingFee', 'discountAmount', 'total', 'relatedProducts', 'coupon'));
    }

    public function applyCoupon(Request $request)
    {
        $code = $request->code;
        if (!$code) {
            return redirect()->back()->with('error', 'Vui lòng nhập mã giảm giá.');
        }

        $now = Carbon::now();
        $coupon = Coupon::where('code', $code)
            ->where('status', 1)
            ->where(function($q) use ($now) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->first();

        if (!$coupon) {
            return redirect()->back()->with('error', 'Mã giảm giá không hợp lệ hoặc đã hết hạn.');
        }

        // Check usage limit
        if ($coupon->usage_limit > 0 && $coupon->used_count >= $coupon->usage_limit) {
            return redirect()->back()->with('error', 'Mã giảm giá này đã hết lượt sử dụng.');
        }

        // Check min order amount
        $cartItems = Session::get('cart', []);
        $subtotal = collect($cartItems)->sum(function ($item) {
            return ($item['sale_price'] ?? $item['price']) * $item['quantity'];
        });

        if ($coupon->min_order_amount > 0 && $subtotal < $coupon->min_order_amount) {
            return redirect()->back()->with('error', 'Đơn hàng tối thiểu ' . number_format($coupon->min_order_amount, 0, ',', '.') . '₫ để sử dụng mã này.');
        }

        Session::put('coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value
        ]);

        return redirect()->back()->with('success', 'Đã áp dụng mã giảm giá thành công!');
    }

    public function removeCoupon()
    {
        Session::forget('coupon');
        return redirect()->back()->with('success', 'Đã xóa mã giảm giá.');
    }

    public function add(Request $request)
    {
        $variant = ProductVariant::with('product')->findOrFail($request->variant_id);
        $cart = Session::get('cart', []);

        if (isset($cart[$variant->id])) {
            $cart[$variant->id]['quantity'] += $request->quantity ?? 1;
        } else {
            $cart[$variant->id] = [
                'id' => $variant->id,
                'name' => $variant->product->name,
                'sku' => $variant->sku,
                'price' => $variant->price,
                'sale_price' => $variant->sale_price,
                'thumbnail' => $variant->variant_image ?? $variant->product->thumbnail,
                'quantity' => $request->quantity ?? 1,
            ];
        }

        Session::put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'message' => 'Đã thêm vào giỏ hàng!',
            'cart_count' => count($cart)
        ]);
    }

    public function getCartData()
    {
        $cart = Session::get('cart', []);
        $subtotal = collect($cart)->sum(function ($item) {
            return ($item['sale_price'] ?? $item['price']) * $item['quantity'];
        });

        // Basic formatting
        $total_formatted = number_format($subtotal, 0, ',', '.') . '₫';
        
        $items = [];
        foreach ($cart as $item) {
            $items[] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'thumbnail' => $item['thumbnail'],
                'quantity' => $item['quantity'],
                'price_formatted' => number_format($item['sale_price'] ?? $item['price'], 0, ',', '.') . '₫'
            ];
        }

        return response()->json([
            'items' => $items,
            'cart_count' => count($cart),
            'total_formatted' => $total_formatted
        ]);
    }

    public function update(Request $request)
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$request->variant_id])) {
            $cart[$request->variant_id]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Giỏ hàng đã được cập nhật.');
    }

    public function remove($id)
    {
        $cart = Session::get('cart', []);
        
        $id = (string)$id;
        $newCart = [];
        $found = false;

        foreach ($cart as $key => $item) {
            if ((string)$key !== $id) {
                $newCart[$key] = $item;
            } else {
                $found = true;
            }
        }
        
        if ($found) {
            Session::put('cart', $newCart);
            Session::save();
            return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm thành công.');
        }

        return redirect()->route('cart.index')->with('error', 'Không tìm thấy sản phẩm để xóa.');
    }

    public function clear()
    {
        Session::forget('cart');
        return redirect()->back()->with('success', 'Đã xóa toàn bộ giỏ hàng.');
    }
}
