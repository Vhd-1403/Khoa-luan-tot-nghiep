<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->guest(route('customer.login'))->with('info', 'Vui lòng đăng nhập để tiến hành thanh toán.');
        }

        $cartItems = Session::get('cart', []);        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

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

        return view('frontend.checkout.index', compact('cartItems', 'subtotal', 'shippingFee', 'discountAmount', 'total', 'coupon'));
    }

    public function process(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->guest(route('customer.login'))->with('info', 'Vui lòng đăng nhập để tiến hành thanh toán.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'city' => 'required|string',
            'address' => 'required|string',
            'payment_method' => 'required|string',
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'city.required' => 'Vui lòng chọn Tỉnh/Thành phố.',
            'address.required' => 'Vui lòng nhập địa chỉ chi tiết.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
        ]);

        $cartItems = Session::get('cart', []);
        if (empty($cartItems)) {
            return redirect()->route('home')->with('error', 'Giỏ hàng đã hết hạn.');
        }

        $totalAmount = collect($cartItems)->sum(function ($item) {
            return ($item['sale_price'] ?? $item['price']) * $item['quantity'];
        });

        // Get shipping fee from settings
        $settings = \App\Models\Setting::all()->pluck('key_value', 'key_name')->all();
        $shippingFee = (float)($settings['shipping_fee'] ?? 0);

        // Get coupon from session
        $discountAmount = 0;
        $couponId = null;
        $coupon = Session::get('coupon');
        if ($coupon) {
            $couponId = $coupon['id'];
            if ($coupon['type'] == 'fixed') {
                $discountAmount = (float)$coupon['value'];
            } else {
                $discountAmount = ($totalAmount * (float)$coupon['value']) / 100;
            }
        }

        $finalAmount = $totalAmount + $shippingFee - $discountAmount;
        if ($finalAmount < 0) $finalAmount = 0;

        // NEW: Preliminary Stock Check
        foreach ($cartItems as $id => $item) {
            $variant = ProductVariant::find($id);
            if (!$variant || $variant->stock < $item['quantity']) {
                return redirect()->back()->with('error', 'Sản phẩm "' . $item['name'] . '" không đủ hàng trong kho.');
            }
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_code' => 'ORD-' . strtoupper(Str::random(10)),
                'coupon_id' => $couponId,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'shipping_fee' => $shippingFee,
                'tax_amount' => 0,
                'final_amount' => $finalAmount,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
                'shipping_address' => $request->address . ', ' . $request->city . ' (Người nhận: ' . $request->name . ', SĐT: ' . $request->phone . ')',
                'note' => $request->note,
            ]);

            foreach ($cartItems as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'variant_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['sale_price'] ?? $item['price'],
                    'variant_info' => json_encode(['name' => $item['name'], 'sku' => $item['sku']]),
                ]);

                // Update stock
                $variant = ProductVariant::find($id);
                $variant->decrement('stock', $item['quantity']);
                
                // NEW: Stock Log (Optional but good practice)
                \App\Models\StockLog::create([
                    'variant_id' => $id,
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'reason' => 'Khách hàng đặt hàng: ' . $order->order_code,
                ]);
            }

            // NEW: Increment coupon used_count
            if ($couponId) {
                \App\Models\Coupon::where('id', $couponId)->increment('used_count');
            }

            Session::forget('cart');
            Session::forget('coupon');

            if ($request->payment_method === 'VNPAY') {
                DB::commit(); // Commit before redirecting
                return $this->redirectToVnpay($order);
            }

            DB::commit();
            return view('frontend.checkout.success', compact('order'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    private function redirectToVnpay(Order $order)
    {
        $tmnCode = config('vnpay.vnp_TmnCode');
        $hashSecret = config('vnpay.vnp_HashSecret');
        $vnpUrl = config('vnpay.vnp_Url');
        $returnUrl = route('vnpay.return');

        if (empty($tmnCode) || empty($hashSecret)) {
            return redirect()->route('home')->with('error', 'Cấu hình VNPay chưa hoàn tất. Vui lòng liên hệ quản trị viên.');
        }

        $inputData = [
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $tmnCode,
            "vnp_Amount" => (int)($order->final_amount * 100),
            "vnp_Command" => "pay",
            "vnp_CreateDate" => now()->format('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => request()->ip(),
            "vnp_Locale" => "vn",
            "vnp_OrderInfo" => "Thanh toan don hang #" . $order->order_code,
            "vnp_OrderType" => "billpayment",
            "vnp_ReturnUrl" => $returnUrl,
            "vnp_TxnRef" => $order->id,
        ];

        ksort($inputData);

        $query = "";
        $i = 0;
        $hashdata = "";

        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnpSecureHash = hash_hmac('sha512', $hashdata, $hashSecret);
        $paymentUrl = $vnpUrl . "?" . $query . "vnp_SecureHash=" . $vnpSecureHash;

        return redirect($paymentUrl);
    }

    public function vnpayReturn(Request $request)
    {
        $hashSecret = config('vnpay.vnp_HashSecret');

        $vnpData = $request->all();
        $secureHash = $vnpData['vnp_SecureHash'] ?? null;

        unset($vnpData['vnp_SecureHash'], $vnpData['vnp_SecureHashType']);

        ksort($vnpData);

        $i = 0;
        $hashdata = "";
        foreach ($vnpData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $checkHash = hash_hmac('sha512', $hashdata, $hashSecret);

        if (!$secureHash || $checkHash !== $secureHash) {
            return redirect()->route('account.orders')->with('error', 'Sai chữ ký VNPAY');
        }

        $orderId = $request->get('vnp_TxnRef');
        $responseCode = $request->get('vnp_ResponseCode');

        $order = Order::find($orderId);
        if (!$order) {
            return redirect()->route('account.orders')->with('error', 'Không tìm thấy đơn hàng');
        }

        if ($responseCode === '00') {
            $order->payment_status = 'paid';
            $order->status = 'pending';
            $order->save();

            Session::forget('cart');
            Session::forget('coupon');

            return view('frontend.checkout.success', compact('order'))->with('success', 'Thanh toán VNPay thành công!');
        }

        // Fail / cancel
        $order->payment_status = 'unpaid';
        $order->status = 'cancelled';
        $order->save();

        return redirect()->route('account.orders')->with('error', 'Thanh toán VNPay thất bại hoặc bị hủy!');
    }
}
