@extends('frontend.layouts.app')

@section('title', 'Đặt hàng thành công - LUXURY SHOPPING')

@section('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* ─── Progress Steps (Match Checkout) ─── */
    .cart-steps { display: flex; justify-content: center; align-items: center; gap: 30px; margin-bottom: 35px; }
    .step-item { display: flex; align-items: center; gap: 10px; opacity: 0.3; }
    .step-item.active { opacity: 1; }
    .step-num { width: 28px; height: 28px; border-radius: 50%; background: #000; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; }
    .step-item.active .step-num { background: var(--primary); }
    .step-text { font-weight: 800; font-size: 13px; text-transform: uppercase; }
    .step-line { width: 40px; height: 1.5px; background: #eee; }

    /* Premium Success Layout */
    .suc-box { max-width: 700px; margin: 40px auto; text-align: center; background: #fff; border-radius: 16px; padding: 60px 40px; box-shadow: 0 10px 40px rgba(0,0,0,0.03); border: 1px solid #eee; position: relative; }
    
    .suc-icon { width: 100px; height: 100px; background: rgba(52, 199, 89, 0.08); color: #34C759; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin: 0 auto 30px; border: 2px solid #fff; box-shadow: 0 8px 20px rgba(52, 199, 89, 0.15); }

    .suc-title { font-size: 28px; font-weight: 950; letter-spacing: -1px; margin-bottom: 15px; color: #111; }
    .suc-p { color: #666; font-size: 15px; font-weight: 650; line-height: 1.7; margin-bottom: 40px; }

    /* Order Code Card - Refined Ticket */
    .order-ticket { background: #fdfdfd; border: 1.5px dashed #edf1f7; border-radius: 16px; padding: 25px 40px; display: inline-block; margin-bottom: 40px; position: relative; }
    .order-ticket::after, .order-ticket::before { content: ''; position: absolute; top: 50%; width: 24px; height: 24px; background: #fff; border-radius: 50%; border: 1.5px solid #edf1f7; margin-top: -12px; }
    .order-ticket::before { left: -13px; }
    .order-ticket::after { right: -13px; }
    
    .o-label { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #999; letter-spacing: 1px; display: block; margin-bottom: 10px; }
    .o-code { font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 24px; font-weight: 950; letter-spacing: 2px; color: var(--primary); }

    /* Action Buttons - Standardized */
    .suc-acts { display: flex; gap: 15px; justify-content: center; max-width: 500px; margin: 0 auto; }
    .btn-lux-s { flex: 1; height: 55px; border-radius: 12px; font-weight: 900; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.3s; text-transform: uppercase; letter-spacing: 0.5px; }
    .btn-lux-home { background: #f8f9fa; color: #111; border: 1.5px solid #eee; }
    .btn-lux-track { background: var(--primary); color: #fff; border: none; box-shadow: 0 8px 16px rgba(0,102,255,0.12); }
    .btn-lux-s:hover { transform: translateY(-3px); }
    .btn-lux-track:hover { background: #000; box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
    .btn-lux-home:hover { background: #fff; border-color: #ddd; }

    /* Trust Footer Info */
    .suc-info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; text-align: left; margin-top: 50px; padding-top: 40px; border-top: 1px solid #f8f9fa; }
    @media (max-width: 576px) { .suc-info-grid { grid-template-columns: 1fr; } }
    .info-item { display: flex; gap: 12px; align-items: flex-start; }
    .info-item i { width: 32px; height: 32px; background: #f8f9fa; border-radius: 8px; color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
    .info-item div b { font-size: 12px; font-weight: 800; color: #111; display: block; margin-bottom: 2px; }
    .info-item div p { font-size: 11px; color: #888; margin: 0; font-weight: 600; line-height: 1.4; }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="cart-steps">
        <div class="step-item active"><div class="step-num">1</div><div class="step-text">Giỏ hàng</div></div>
        <div class="step-line"></div>
        <div class="step-item active"><div class="step-num">2</div><div class="step-text">Thanh toán</div></div>
        <div class="step-line"></div>
        <div class="step-item active"><div class="step-num">3</div><div class="step-text">Hoàn tất</div></div>
    </div>

    <div class="suc-box shadow-sm" data-aos="zoom-in">
        <div class="suc-icon animate__animated animate__bounceIn">
            <i class="fas fa-check"></i>
        </div>
        
        <h1 class="suc-title">THANH TOÁN THÀNH CÔNG!</h1>
        <p class="suc-p mx-auto" style="max-width: 500px;">Cảm ơn bạn đã tin chọn chúng tôi. Đơn hàng của bạn đã được tiếp nhận và xử lý ngay lập tức.</p>

        <div class="order-ticket">
            <span class="o-label">MÃ ĐƠN HÀNG CỦA BẠN</span>
            <div class="o-code">{{ $order->order_code ?? 'MD-' . strtoupper(Str::random(8)) }}</div>
        </div>

        <div class="suc-acts">
            <a href="{{ route('home') }}" class="btn-lux-s btn-lux-home text-decoration-none">
                <i class="fas fa-arrow-left"></i> TIẾP TỤC MUA SẮM
            </a>
            <a href="{{ route('account.orders') }}" class="btn-lux-s btn-lux-track text-decoration-none">
                <i class="fas fa-box-open"></i> THEO DÕI ĐƠN HÀNG
            </a>
        </div>

        <div class="suc-info-grid">
            <div class="info-item">
                <i class="fas fa-envelope-open-text"></i>
                <div>
                    <b>Xác nhận email</b>
                    <p>Thông tin chi tiết đã được gửi về email của bạn.</p>
                </div>
            </div>
            <div class="info-item">
                <i class="fas fa-phone-volume"></i>
                <div>
                    <b>Gọi xác nhận</b>
                    <p>CSKH sẽ liên hệ với bạn trong vòng 15-30 phút.</p>
                </div>
            </div>
            <div class="info-item">
                <i class="fas fa-truck-fast"></i>
                <div>
                    <b>Vận chuyển siêu tốc</b>
                    <p>Sản phẩm sẽ được giao sớm nhất đến tay bạn.</p>
                </div>
            </div>
            <div class="info-item">
                <i class="fas fa-shield-heart"></i>
                <div>
                    <b>Kiểm tra hàng</b>
                    <p>Bạn được quyền kiểm tra hàng trước khi thanh toán.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>
@endsection
