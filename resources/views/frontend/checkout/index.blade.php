@extends('frontend.layouts.app')

@section('title', 'Thanh toán cao cấp')

@section('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* ─── Progress Steps (Match Cart) ─── */
    .cart-steps { display: flex; justify-content: center; align-items: center; gap: 30px; margin-bottom: 35px; }
    .step-item { display: flex; align-items: center; gap: 10px; opacity: 0.3; }
    .step-item.active { opacity: 1; }
    .step-num { width: 28px; height: 28px; border-radius: 50%; background: #000; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; }
    .step-item.active .step-num { background: var(--primary); }
    .step-text { font-weight: 800; font-size: 13px; text-transform: uppercase; }
    .step-line { width: 40px; height: 1.5px; background: #eee; }

    /* Premium Checkout Layout */
    .chk-wrapper { display: grid; grid-template-columns: 1fr 420px; gap: 30px; }
    @media (max-width: 991px) { .chk-wrapper { grid-template-columns: 1fr; } }
    
    .chk-card { background: #fff; border-radius: 16px; padding: 30px; border: 1px solid #eee; margin-bottom: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.02); }
    .chk-sticky { position: sticky; top: 110px; }

    .sec-t { display: flex; align-items: center; gap: 12px; margin-bottom: 30px; }
    .sec-t i { font-size: 20px; color: var(--primary); }
    .sec-t h3 { font-size: 18px; font-weight: 900; margin: 0; letter-spacing: -0.5px; }

    /* Modern Inputs - Match Cart */
    .form-l-group { margin-bottom: 20px; }
    .form-l-label { display: block; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; color: #888; margin-bottom: 8px; }
    .form-lux { background: #fdfdfd; border: 1.5px solid #edf1f7; border-radius: 12px; padding: 12px 18px; font-size: 14px; font-weight: 650; width: 100%; outline: none; transition: 0.3s; color: #111; }
    .form-lux:focus { background: #fff; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(0,102,255,0.08); }
    
    .payment-box { display: flex; flex-direction: column; gap: 12px; }
    .pm-item { border: 1.5px solid #edf1f7; border-radius: 16px; padding: 20px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 15px; position: relative; }
    .pm-item.active { border-color: var(--primary); background: rgba(0,102,255,0.02); }
    .pm-item input { width: 18px; height: 18px; accent-color: var(--primary); flex-shrink: 0; }
    .pm-item i { font-size: 22px; color: #999; width: 30px; text-align: center; }
    .pm-item.active i { color: var(--primary); }
    .pm-item b { font-size: 14px; font-weight: 900; display: block; margin-bottom: 2px; color: #111; }
    .pm-item span { font-size: 11px; color: #777; font-weight: 600; line-height: 1.4; }

    /* Summary Sidebar - Match Cart summary-card */
    .sum-card { background: #fff; border-radius: 16px; padding: 25px; border: 1px solid #eee; box-shadow: 0 5px 25px rgba(0,0,0,0.03); }
    .p-item-sm { display: flex; gap: 12px; margin-bottom: 15px; align-items: center; padding-bottom: 15px; border-bottom: 1px solid #f8f9fa; }
    .p-item-sm:last-child { border: none; margin-bottom: 0; padding-bottom: 0; }
    .p-item-sm img { width: 55px; height: 55px; border-radius: 10px; border: 1px solid #eee; object-fit: cover; }
    .p-item-sm div b { font-size: 13px; font-weight: 900; display: block; line-height: 1.3; margin-bottom: 2px; color: #111; }
    .p-item-sm div span { font-size: 10px; color: #999; font-weight: 700; }
    
    .sum-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 13px; font-weight: 750; color: #666; }
    .sum-row.final { font-size: 18px; font-weight: 950; color: #111; border-top: 1.5px dashed #eee; padding-top: 20px; margin-top: 20px; }
    .sum-row.final span:last-child { color: var(--secondary); }

    .btn-lux-order { height: 60px; width: 100%; border-radius: 14px; background: var(--primary); color: #fff; border: none; font-weight: 950; font-size: 16px; letter-spacing: 0.5px; box-shadow: 0 12px 24px rgba(0,102,255,0.15); transition: 0.4s; display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 25px; text-transform: uppercase; }
    .btn-lux-order:hover { transform: translateY(-4px); background: #000; box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
    .btn-lux-order:active { transform: translateY(-1px); }

    /* ─── Service Commitments (Match Cart) ─── */
    .service-commitments { margin-top: 50px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 1px; background: #eee; border: 1px solid #eee; border-radius: 20px; overflow: hidden; }
    @media (max-width: 768px) { .service-commitments { grid-template-columns: repeat(2, 1fr); } }
    .commitment-item { text-align: center; background: #fff; padding: 25px 15px; transition: 0.3s; }
    .commitment-item:hover { background: #fafafa; }
    .commitment-icon { font-size: 24px; color: var(--primary); margin-bottom: 10px; }
    .commitment-item h5 { font-size: 12px; font-weight: 800; margin-bottom: 4px; text-transform: uppercase; color: #111; }
    .commitment-item p { font-size: 10px; color: #888; margin: 0; font-weight: 600; }

    .payment-trust { display: flex; gap: 12px; align-items: center; justify-content: center; margin-top: 20px; opacity: 0.5; filter: grayscale(1); }
    .payment-trust img { height: 16px; }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="cart-steps">
        <div class="step-item active"><div class="step-num">1</div><div class="step-text">Giỏ hàng</div></div>
        <div class="step-line"></div>
        <div class="step-item active"><div class="step-num">2</div><div class="step-text">Thanh toán</div></div>
        <div class="step-line"></div>
        <div class="step-item"><div class="step-num">3</div><div class="step-text">Hoàn tất</div></div>
    </div>

    <div class="chk-wrapper">
        <!-- Forms -->
        <main data-aos="fade-right">
            @if(session('error'))
            <div class="alert alert-danger border-0 rounded-4 py-3 px-4 mb-4 shadow-sm fw-bold">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger border-0 rounded-4 py-3 px-4 mb-4 shadow-sm">
                <ul class="mb-0 list-unstyled fw-bold">
                    @foreach($errors->all() as $error)
                        <li><i class="fas fa-times-circle me-2"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form id="chkForm" action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <div class="chk-card">
                    <div class="sec-t">
                        <i class="fas fa-shipping-fast"></i>
                        <h3>ĐỊA CHỈ GIAO HÀNG</h3>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-l-group">
                                <label class="form-l-label">Họ và tên người nhận</label>
                                <input type="text" name="name" class="form-lux" placeholder="Nguyễn Văn A" value="{{ auth()->user()->name ?? '' }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-l-group">
                                <label class="form-l-label">Số điện thoại liên hệ</label>
                                <input type="text" name="phone" class="form-lux" placeholder="0123 456 789" value="{{ auth()->user()->phone ?? '' }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-l-group">
                        <label class="form-l-label">Địa chỉ email (Để nhận thông báo)</label>
                        <input type="email" name="email" class="form-lux" placeholder="ten-cua-ban@gmail.com" value="{{ auth()->user()->email ?? '' }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-l-group">
                                <label class="form-l-label">Tỉnh / Thành phố</label>
                                <select name="city" class="form-lux" required>
                                    <option value="">Chọn khu vực của bạn</option>
                                    <option value="Hồ Chí Minh">TP. Hồ Chí Minh</option>
                                    <option value="Hà Nội">TP. Hà Nội</option>
                                    <option value="Đà Nẵng">TP. Đà Nẵng</option>
                                    <option value="Cần Thơ">TP. Cần Thơ</option>
                                    <option value="Hải Phòng">TP. Hải Phòng</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-l-group">
                                <label class="form-l-label">Địa chỉ chi tiết (Số nhà, tên đường)</label>
                                <input type="text" name="address" class="form-lux" placeholder="Số 123, Đường ABC..." value="{{ auth()->user()->address ?? '' }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-l-group mb-0">
                        <label class="form-l-label">Ghi chú giao hàng (Không bắt buộc)</label>
                        <textarea name="note" class="form-lux" rows="2" placeholder="VD: Giao giờ hành chính, gọi trước khi đến..."></textarea>
                    </div>
                </div>

                <div class="chk-card">
                    <div class="sec-t">
                        <i class="fas fa-credit-card"></i>
                        <h3>PHƯƠNG THỨC THANH TOÁN</h3>
                    </div>
                    
                    <div class="payment-box">
                        <div class="pm-item active" onclick="setPM('COD')">
                            <input type="radio" name="payment_method" value="COD" id="p_cod" checked>
                            <i class="fas fa-money-bill-wave"></i>
                            <div>
                                <b>THANH TOÁN KHI NHẬN HÀNG (COD)</b>
                                <span>Kiểm tra hàng thoải mái trước khi thanh toán. An toàn tuyệt đối.</span>
                            </div>
                        </div>
                        
                        <div class="pm-item" onclick="setPM('BANK')">
                            <input type="radio" name="payment_method" value="BANK" id="p_bank">
                            <i class="fas fa-university"></i>
                            <div>
                                <b>CHUYỂN KHOẢN NGÂN HÀNG (FAST TRANSFER)</b>
                                <span>Thanh toán nhanh qua QR Code. Đơn hàng sẽ được ưu tiên xử lý sớm.</span>
                            </div>
                        </div>

                        <div class="pm-item" onclick="setPM('VNPAY')">
                            <input type="radio" name="payment_method" value="VNPAY" id="p_vnpay">
                            <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-VNPAY-QR-1.png" style="height: 22px; width: auto;" alt="VNPay">
                            <div>
                                <b>THANH TOÁN ONLINE QUA VNPAY (ATM/CREDIT)</b>
                                <span>Hỗ trợ thẻ ATM nội địa, thẻ Visa/Mastercard, ví VNPay... Xử lý tức thì.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Service Commitments (Match Cart) -->
            <div class="service-commitments" data-aos="fade-up">
                <div class="commitment-item">
                    <div class="commitment-icon"><i class="fas fa-truck-fast"></i></div>
                    <h5>Giao hàng 2h</h5>
                    <p>Nội thành HCM & HN</p>
                </div>
                <div class="commitment-item">
                    <div class="commitment-icon"><i class="bi bi-shield-check"></i></div>
                    <h5>Bảo hành 12th</h5>
                    <p>Chính hãng 100%</p>
                </div>
                <div class="commitment-item">
                    <div class="commitment-icon"><i class="fas fa-arrows-rotate"></i></div>
                    <h5>Đổi trả 30 ngày</h5>
                    <p>Lỗi là đổi mới</p>
                </div>
                <div class="commitment-item">
                    <div class="commitment-icon"><i class="fas fa-headset"></i></div>
                    <h5>Hỗ trợ 24/7</h5>
                    <p>Giải đáp mọi thắc mắc</p>
                </div>
            </div>
        </main>

        <!-- Summary -->
        <aside class="chk-sticky" data-aos="fade-left">
            <div class="sum-card">
                <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                    <h5 class="fw-950 mb-0 fs-6 text-uppercase letter-spacing-1">Tóm tắt đơn hàng</h5>
                    <a href="{{ route('cart.index') }}" class="small fw-800 text-primary text-decoration-none">SỬA</a>
                </div>

                <div class="p-list-sm">
                    @foreach($cartItems as $item)
                    <div class="p-item-sm">
                        <img src="{{ Str::startsWith($item['thumbnail'], 'http') ? $item['thumbnail'] : asset('storage/' . $item['thumbnail']) }}">
                        <div class="flex-grow-1">
                            <b>{{ $item['name'] }}</b>
                            <span>x{{ $item['quantity'] }} • {{ number_format($item['sale_price'] ?? $item['price'], 0, ',', '.') }}₫</span>
                        </div>
                        <div class="fw-900 text-dark">{{ number_format(($item['sale_price'] ?? $item['price']) * $item['quantity'], 0, ',', '.') }}₫</div>
                    </div>
                    @endforeach
                </div>

                <div class="sum-rows mt-4 pt-4 border-top">
                    <div class="sum-row">
                        <span>Tạm tính hàng hóa:</span>
                        <span class="text-dark">{{ number_format($subtotal, 0, ',', '.') }}₫</span>
                    </div>
                    <div class="sum-row">
                        <span>Phí vận chuyển:</span>
                        <span class="{{ $shippingFee > 0 ? 'text-dark' : 'text-success fw-900' }}">
                            {{ $shippingFee > 0 ? number_format($shippingFee, 0, ',', '.') . '₫' : 'MIỄN PHÍ' }}
                        </span>
                    </div>

                    @if($discountAmount > 0)
                    <div class="sum-row text-danger">
                        <span>Giảm giá {{ $coupon ? '(' . $coupon['code'] . ')' : '' }}:</span>
                        <span>-{{ number_format($discountAmount, 0, ',', '.') }}₫</span>
                    </div>
                    @endif
                    
                    <div class="sum-row final">
                        <span>TỔNG THANH TOÁN:</span>
                        <span>{{ number_format($total, 0, ',', '.') }}₫</span>
                    </div>

                    <button class="btn-lux-order" onclick="$('#chkForm').submit()">
                        XÁC NHẬN ĐẶT HÀNG <i class="fas fa-shield-check"></i>
                    </button>
                    
                    <div class="payment-trust">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/98/Visa_Inc._logo_%282005%E2%80%932014%29.svg"
                                    alt="Visa" alt="Visa">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard">
                        <img src="https://static.mservice.io/img/logo-momo.png" alt="MoMo" style="height: 18px;">
                        <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-VNPAY-QR-1.png" alt="VNPay" style="height: 14px;">
                    </div>
                    
                    <div class="text-center mt-3">
                        <span class="text-muted smaller fw-700 uppercase" style="font-size: 10px; letter-spacing: 0.5px;">
                            <i class="fas fa-lock me-1"></i> GIAO DỊCH BẢO MẬT 256-BIT SSL
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 p-4 rounded-4 border-light bg-white shadow-sm border text-center">
                 <p class="text-muted smaller mb-0">Hỗ trợ thanh toán nhanh 24/7: <b class="text-primary d-block fs-5 mt-1">{{ $siteSettings['phone'] ?? '1900 6688' }}</b></p>
            </div>
        </aside>
    </div>
</div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
    
    function setPM(type) {
        $('.pm-item').removeClass('active');
        if(type === 'COD') {
            $('#p_cod').prop('checked', true).closest('.pm-item').addClass('active');
        } else if(type === 'BANK') {
            $('#p_bank').prop('checked', true).closest('.pm-item').addClass('active');
        } else {
            $('#p_vnpay').prop('checked', true).closest('.pm-item').addClass('active');
        }
    }
</script>
@endsection
