@extends('frontend.layouts.app')

@section('title', 'Giỏ hàng của bạn')

@section('styles')
    <style>
        /* ─── Progress Steps ─── */
        .cart-steps {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin-bottom: 35px;
        }

        .step-item {
            display: flex;
            align-items: center;
            gap: 10px;
            opacity: 0.3;
        }

        .step-item.active {
            opacity: 1;
        }

        .step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #000;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
        }

        .step-item.active .step-num {
            background: var(--primary);
        }

        .step-text {
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
        }

        .step-line {
            width: 40px;
            height: 1.5px;
            background: #eee;
        }

        /* ─── Main Grid ─── */
        .cart-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (max-width: 991px) {
            .cart-grid {
                grid-template-columns: 1fr;
            }
        }

        .cart-left {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #eee;
        }

        .cart-right-sticky {
            position: sticky;
            top: 100px;
        }

        /* Table & Rows */
        .cart-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .cart-table th {
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 800;
            color: #999;
            text-transform: uppercase;
        }

        .cart-item-row {
            background: #fafafa;
            border-radius: 12px;
            transition: 0.3s;
        }

        .cart-item-row:hover {
            background: #fefefe;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.02);
        }

        .cart-item-row td {
            padding: 15px 12px;
            vertical-align: middle;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }

        .cart-item-row td:first-child {
            border-left: 1px solid #eee;
            border-radius: 12px 0 0 12px;
        }

        .cart-item-row td:last-child {
            border-right: 1px solid #eee;
            border-radius: 0 12px 12px 0;
        }

        .prod-card {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
        }

        .prod-card img {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            object-fit: cover;
        }

        .prod-card h4 {
            font-size: 14px;
            font-weight: 800;
            margin: 0;
            color: #111;
            line-height: 1.3;
        }

        .prod-card span {
            font-size: 11px;
            color: #888;
            display: block;
            margin-top: 2px;
        }

        .qty-box {
            display: flex;
            align-items: center;
            background: #eee;
            border-radius: 8px;
            padding: 2px;
            width: 85px;
            justify-content: space-between;
        }

        .qty-btn {
            width: 24px;
            height: 24px;
            border: none;
            background: #fff;
            border-radius: 6px;
            font-weight: 800;
            font-size: 12px;
        }

        .qty-box input {
            border: none;
            background: transparent;
            width: 25px;
            text-align: center;
            font-weight: 800;
            font-size: 12px;
            outline: none;
        }

        .price-total {
            font-size: 15px;
            font-weight: 900;
            color: var(--primary);
        }



        /* Summary Card */
        .summary-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #eee;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.02);
        }

        .summary-title {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-weight: 600;
            color: #666;
            font-size: 13px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            border-top: 1.5px dashed #eee;
            padding-top: 12px;
            margin-top: 12px;
            font-size: 20px;
            font-weight: 900;
            color: #111;
        }

        .total-row span:last-child {
            color: var(--secondary);
        }

        .btn-checkout {
            width: 100%;
            height: 50px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: 900;
            margin-top: 15px;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(0, 65, 208, 0.1);
            font-size: 14px;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            background: #000;
        }

        /* Suggested Products - FIXED visibility */
        .suggestion-box {
            margin-top: 40px;
        }

        .suggestion-item {
            background: #fff;
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #eee;
            height: 100%;
            transition: 0.3s;
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .suggestion-item:hover {
            border-color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }

        .suggestion-img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .suggestion-name {
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 6px;
            height: 34px;
            overflow: hidden;
            color: #111;
            line-height: 1.4;
        }

        .suggestion-price {
            font-size: 14px;
            font-weight: 900;
            color: var(--secondary);
            display: block;
        }

        @media (max-width: 576px) {
            .cart-table thead {
                display: none;
            }

            .cart-item-row {
                display: flex;
                flex-direction: column;
                padding: 12px;
                gap: 8px;
            }

            .cart-item-row td {
                border: none !important;
                padding: 4px 0 !important;
                width: 100% !important;
                text-align: left !important;
            }

            .cart-item-row td:last-child {
                text-align: right !important;
            }
        }

        /* ─── Promo Banner ─── */
        .cart-promo-banner {
            background: linear-gradient(135deg, #f0f7ff 0%, #ffffff 100%);
            border: 1px dashed #0061d0;
            border-radius: 12px;
            padding: 12px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .promo-icon {
            width: 36px;
            height: 36px;
            background: var(--primary);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .promo-text b {
            display: block;
            color: var(--primary);
            font-size: 13px;
        }

        .promo-text span {
            font-size: 11px;
            color: #666;
            font-weight: 600;
            display: block;
        }

        .promo-text a {
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            text-decoration: underline;
            margin-top: 3px;
            display: inline-block;
        }

        .promo-text a:hover {
            color: #000;
        }

        /* ─── Service Commitments ─── */
        .service-commitments {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: #eee;
            border: 1px solid #eee;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        @media (max-width: 768px) {
            .service-commitments {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .commitment-item {
            text-align: center;
            background: #fff;
            padding: 25px 15px;
            transition: 0.3s;
        }

        .commitment-item:hover {
            background: #fafafa;
        }

        .commitment-icon {
            font-size: 28px;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .commitment-item h5 {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 4px;
            text-transform: uppercase;
            color: #111;
        }

        .commitment-item p {
            font-size: 11px;
            color: #777;
            margin: 0;
            font-weight: 600;
        }

        /* Payment Badges */
        .payment-trust {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            opacity: 0.6;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .payment-trust img {
            height: 16px;
            filter: grayscale(1);
            transition: 0.3s;
        }

        .payment-trust img:hover {
            filter: grayscale(0);
        }
    </style>
@endsection

@section('content')
    <div class="container py-4">
        <div class="cart-steps">
            <div class="step-item active">
                <div class="step-num">1</div>
                <div class="step-text">Giỏ hàng</div>
            </div>
            <div class="step-line"></div>
            <div class="step-item">
                <div class="step-num">2</div>
                <div class="step-text">Thanh toán</div>
            </div>
            <div class="step-line"></div>
            <div class="step-item">
                <div class="step-num">3</div>
                <div class="step-text">Hoàn tất</div>
            </div>
        </div>



        @if(count($cartItems) > 0)
            <div class="cart-promo-banner">
                <div class="promo-icon"><i class="fas fa-truck-fast"></i></div>
                <div class="promo-text">
                    <b>MIỄN PHÍ VẬN CHUYỂN TOÀN QUỐC</b>
                    <span>Ưu đãi đặc biệt cho đơn hàng từ 500.000₫.</span>
                    <a href="{{ route('coupon.index') }}">Xem tất cả mã giảm giá <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <div class="cart-grid">
                <div class="cart-left">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-900 fs-4 m-0">Giỏ hàng của bạn ({{ count($cartItems) }})</h2>
                        <form action="{{ route('cart.clear') }}" method="POST"
                            onsubmit="return confirm('Xóa toàn bộ giỏ hàng?')">
                            @csrf
                            <button type="submit" class="btn btn-link text-danger text-decoration-none small fw-800 p-0"><i
                                    class="fas fa-trash-alt me-1"></i> Xóa tất cả</button>
                        </form>
                    </div>

                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Thành tiền</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $id => $item)
                                <tr class="cart-item-row">
                                    <td>
                                        <a href="{{ route('product.details', $item['slug'] ?? '#') }}" class="prod-card">
                                            <img
                                                src="{{ Str::startsWith($item['thumbnail'], 'http') ? $item['thumbnail'] : asset('storage/' . $item['thumbnail']) }}">
                                            <div>
                                                <h4>{{ $item['name'] }}</h4>
                                                <span>SKU: {{ $item['sku'] }}</span>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="variant_id" value="{{ $id }}">
                                            <div class="qty-box mx-auto">
                                                <button type="button" class="qty-btn" onclick="updateQty(this, -1)">-</button>
                                                <input type="text" name="quantity" value="{{ $item['quantity'] }}" readonly>
                                                <button type="button" class="qty-btn" onclick="updateQty(this, 1)">+</button>
                                            </div>
                                        </form>
                                    </td>
                                    <td class="text-end">
                                        <div class="price-total">
                                            {{ number_format(($item['sale_price'] ?? $item['price']) * $item['quantity'], 0, ',', '.') }}₫
                                        </div>
                                    </td>
                                    <td class="text-end" style="width: 100px;">
                                        <button type="button" class="btn btn-sm btn-outline-danger fw-800 rounded-pill px-3"
                                            onclick="deleteCartItem('{{ $id }}')">
                                            <i class="fas fa-trash-alt"></i> Xóa
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="cart-right">
                    <div class="cart-right-sticky">
                        <div class="summary-card">
                            <h3 class="summary-title">Đơn hàng</h3>
                            <div class="summary-row"><span>Tạm tính:</span><b>{{ number_format($subtotal, 0, ',', '.') }}₫</b>
                            </div>
                            <div class="summary-row"><span>Vận chuyển:</span>
                                <b class="{{ $shippingFee > 0 ? '' : 'text-success' }}">
                                    {{ $shippingFee > 0 ? number_format($shippingFee, 0, ',', '.') . '₫' : 'Miễn phí' }}
                                </b>
                            </div>

                            <div class="summary-row {{ $discountAmount > 0 ? 'text-danger' : '' }}">
                                <span>Giảm giá {{ $coupon ? '(' . $coupon['code'] . ')' : '' }}:</span>
                                <b>{{ $discountAmount > 0 ? '-' . number_format($discountAmount, 0, ',', '.') . '₫' : '0₫' }}</b>
                            </div>

                            <div class="total-row"><span>Tổng cộng:</span><span>{{ number_format($total, 0, ',', '.') }}₫</span>
                            </div>

                            <div class="payment-trust">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/9/98/Visa_Inc._logo_%282005%E2%80%932014%29.svg"
                                    alt="Visa">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/1280px-Mastercard-logo.svg.png"
                                    alt="Mastercard">
                                <img src="https://static.mservice.io/img/logo-momo.png" alt="MoMo">
                                <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-VNPAY-QR-1.png"
                                    alt="VNPay">
                            </div>

                            <div class="mt-3 p-3 bg-light rounded-4 text-start">
                                @if($coupon)
                                    <div
                                        class="coupon-badge d-flex align-items-center justify-content-between bg-primary-subtle border border-primary-subtle p-2 rounded-3">
                                        <div>
                                            <div class="small fw-800 text-primary uppercase" style="font-size: 10px;">Đã áp dụng mã:
                                            </div>
                                            <div class="fw-900 text-primary-emphasis">{{ $coupon['code'] }}</div>
                                        </div>
                                        <a href="{{ route('cart.coupon.remove') }}"
                                            class="btn btn-sm btn-light rounded-circle shadow-sm p-0 d-flex align-items-center justify-content-center"
                                            style="width: 24px; height: 24px;" title="Xóa mã">
                                            <i class="bi bi-x-lg text-danger" style="font-size: 12px; font-weight: 800;"></i>
                                        </a>
                                    </div>
                                @else
                                    <form action="{{ route('cart.coupon.apply') }}" method="POST">
                                        @csrf
                                        <label class="small fw-800 text-muted uppercase mb-2 d-block text-start"
                                            style="font-size: 11px;">Mã giảm giá:</label>
                                        <div class="d-flex gap-2">
                                            <input type="text" name="code"
                                                class="form-control form-control-sm border-0 shadow-sm flex-grow-1"
                                                placeholder="Nhập mã ưu đãi...">
                                            <button type="submit" class="btn btn-dark btn-sm rounded-pill px-4 fw-800"
                                                style="font-size: 11px; flex-shrink: 0;">ÁP DỤNG</button>
                                        </div>
                                    </form>
                                @endif
                            </div>

                            <button class="btn-checkout" onclick="location.href='{{ route('checkout.index') }}'">THANH TOÁN
                                NGAY</button>

                            <div class="mt-3 text-center small text-muted fw-700">
                                <i class="fas fa-shield-alt text-success me-1"></i> Thanh toán an toàn 100%
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service Commitments -->
            <div class="service-commitments">
                <div class="commitment-item">
                    <div class="commitment-icon"><i class="bi bi-truck"></i></div>
                    <h5>Giao hàng 2h</h5>
                    <p>TP.HCM & Hà Nội</p>
                </div>
                <div class="commitment-item">
                    <div class="commitment-icon"><i class="bi bi-shield-check"></i></div>
                    <h5>Bảo hành 12th</h5>
                    <p>Chính hãng 100%</p>
                </div>
                <div class="commitment-item">
                    <div class="commitment-icon"><i class="bi bi-arrow-repeat"></i></div>
                    <h5>Đổi trả 30 ngày</h5>
                    <p>Nếu có lỗi từ NSX</p>
                </div>
                <div class="commitment-item">
                    <div class="commitment-icon"><i class="bi bi-headset"></i></div>
                    <h5>Hỗ trợ 24/7</h5>
                    <p>Giải đáp mọi thắc mắc</p>
                </div>
            </div>

        @else
            <div class="text-center py-5">
                <h2 class="fw-900 mb-4">Giỏ hàng đang trống</h2>
                <a href="{{ route('products.all') }}" class="btn btn-primary px-5 rounded-pill fw-900">MUA SẮM NGAY</a>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <form id="delete-form" method="POST" style="display:none;">
        @csrf @method('DELETE')
    </form>

    <script>
        function updateQty(btn, delta) {
            let input = $(btn).siblings('input');
            let cur = parseInt(input.val());
            cur += delta;
            if (cur < 1) cur = 1;
            input.val(cur);
            $(btn).closest('form').submit();
        }

        function deleteCartItem(id) {
            if (confirm('Xóa sản phẩm này khỏi giỏ hàng?')) {
                let form = document.getElementById('delete-form');
                form.action = '/cart/remove/' + id;
                form.submit();
            }
        }
    </script>
@endsection