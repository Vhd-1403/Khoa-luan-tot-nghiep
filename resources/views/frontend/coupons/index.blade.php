@extends('frontend.layouts.app')

@section('title', 'Mã Giảm Giá & Ưu Đãi - ')

@section('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* Ultra-Premium Coupon UI */
    .cup-header { 
        position: relative;
        background: url('{{ asset("frontend_assets/images/coupon.png") }}') no-repeat center center;
        background-size: cover;
        border-radius: 30px; 
        padding: 90px 40px; 
        text-align: center; 
        margin-bottom: 50px; 
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: 0 40px 80px rgba(0,0,0,0.15);
    }
    .cup-header::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.6) 100%);
        backdrop-filter: blur(4px);
        z-index: 1;
    }
    .cup-header h1 { position: relative; z-index: 2; font-size: 52px; font-weight: 950; letter-spacing: -2px; margin-bottom: 20px; color: #fff; text-transform: uppercase; text-shadow: 0 5px 20px rgba(0,0,0,0.5); }
    .cup-header p { position: relative; z-index: 2; font-size: 16px; color: rgba(255,255,255,0.9); max-width: 700px; margin: 0 auto; line-height: 1.8; font-weight: 600; }

    /* Filter Bar Glass */
    .filter-bar { 
        background: rgba(255,255,255,0.8);
        backdrop-filter: blur(25px);
        border-radius: 20px; 
        padding: 18px 30px; 
        margin-bottom: 40px; 
        border: 1px solid rgba(255,255,255,0.5); 
        display: flex; 
        align-items: center; 
        justify-content: space-between; 
        gap: 25px; 
        flex-wrap: wrap; 
        box-shadow: 0 15px 35px rgba(0,0,0,0.03);
        margin-top: -30px;
        position: relative;
        z-index: 10;
    }
    .search-box { position: relative; flex-grow: 1; min-width: 250px; }
    .search-box input { border-radius: 12px; border: 1.5px solid #eef1f5; font-size: 14px; padding: 12px 45px 12px 20px; width: 100%; transition: 0.4s; background: #fff; font-weight: 600; }
    .search-box i { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); color: var(--primary); }

    .type-filter select { border-radius: 12px; border: 1.5px solid #eef1f5; font-size: 14px; padding: 12px 40px 12px 15px; background: #fff; cursor: pointer; font-weight: 700; height: 50px; }

    /* Premium Ticket Style Voucher */
    .voucher-card { 
        background: #fff; 
        border-radius: 28px; 
        display: flex; 
        align-items: stretch; 
        margin-bottom: 30px; 
        position: relative; 
        border: 1px solid #f0f2f5; 
        transition: 0.5s cubic-bezier(0.16, 1, 0.3, 1); 
        min-height: 180px; 
        overflow: visible; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }
    .voucher-card:hover { transform: translateY(-8px); border-color: var(--primary); box-shadow: 0 30px 60px rgba(0,65,208,0.12); }
    
    .v-left {
        width: 130px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        border-right: 2px dashed #eef1f5;
        flex-shrink: 0;
        border-radius: 28px 0 0 28px;
        color: #fff;
    }
    .v-grad-blue { background: linear-gradient(135deg, #0041d0 0%, #0066ff 100%); }
    .v-grad-purple { background: linear-gradient(135deg, #6236ff 0%, #9b51e0 100%); }

    /* Circular Cutouts */
    .v-left::before, .v-left::after {
        content: '';
        position: absolute;
        right: -11px;
        width: 22px;
        height: 22px;
        background: #f8f9fa; /* Matches page background */
        border-radius: 50%;
        border: 1px solid #f0f2f5;
        z-index: 5;
    }
    .v-left::before { top: -11px; }
    .v-left::after { bottom: -11px; }

    .v-icon-box { 
        width: 54px; 
        height: 54px; 
        background: rgba(255,255,255,0.2); 
        backdrop-filter: blur(10px);
        border-radius: 16px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-size: 24px; 
        color: #fff; 
        margin-bottom: 12px;
        border: 1.5px solid rgba(255,255,255,0.3);
    }
    .v-perc { font-size: 20px; font-weight: 950; letter-spacing: -0.5px; }

    .v-right {
        flex: 1;
        padding: 25px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: rgba(255,255,255,0.6);
        backdrop-filter: blur(10px);
        border-radius: 0 28px 28px 0;
    }
    .v-tag { font-size: 10px; font-weight: 900; color: #fff; background: #ff3b30; padding: 4px 12px; border-radius: 50px; display: inline-block; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 1px; width: fit-content; }
    .v-name { font-size: 22px; font-weight: 950; color: #111; margin-bottom: 8px; letter-spacing: -0.8px; line-height: 1.1; }
    .v-desc { font-size: 14px; color: #555; font-weight: 600; line-height: 1.5; margin-bottom: 20px; }

    .v-footer { display: flex; align-items: center; justify-content: space-between; margin-top: auto; }
    .v-expiry { font-size: 12px; font-weight: 800; color: #a0a0a0; display: flex; align-items: center; gap: 8px; }
    .v-expiry i { color: #ff3b30; font-size: 14px; }

    .v-copy-btn { 
        background: #111; 
        color: #fff; 
        border: none; 
        padding: 12px 24px; 
        border-radius: 14px; 
        font-weight: 900; 
        font-size: 12px; 
        transition: 0.4s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .v-copy-btn:hover { background: var(--primary); transform: translateY(-3px) scale(1.02); box-shadow: 0 15px 30px rgba(0,65,208,0.2); }
    .v-copy-btn.copied { background: #34c759; }

    .empty-state { padding: 80px 0; text-align: center; color: #ddd; }
    .empty-state i { font-size: 70px; margin-bottom: 20px; }
</style>
@endsection

@section('content')
<div class="container">
    <!-- Breadcrumb -->
    <div class="site-breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span class="active">Ưu đãi độc quyền</span>
    </div>

    <div class="cup-header" data-aos="zoom-out" data-aos-duration="2000">
        <h1>KHO VOUCHER VIP</h1>
        <p>Tiết kiệm tối đa cho bộ PC mơ ước của bạn. Áp dụng ngay các mã giảm giá đặc biệt từ cộng đồng .</p>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar" data-aos="fade-up">
        <div class="search-box">
            <form action="{{ route('coupon.index') }}" method="GET">
                <input type="text" name="search" placeholder="Nhập mã voucher..." value="{{ request('search') }}">
                <i class="fas fa-ticket-alt"></i>
            </form>
        </div>
        <div class="type-filter">
            <form action="{{ route('coupon.index') }}" method="GET" id="filterForm">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                <select name="type" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Tất cả loại mã</option>
                    <option value="fixed" {{ request('type') == 'fixed' ? 'selected' : '' }}>Giảm trực tiếp (₫)</option>
                    <option value="percent" {{ request('type') == 'percent' ? 'selected' : '' }}>Giảm theo phần trăm (%)</option>
                </select>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse($coupons as $coupon)
        <div class="col-lg-6 col-xl-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="voucher-card">
                <div class="v-left {{ $coupon->type == 'percent' ? 'v-grad-blue' : 'v-grad-purple' }}">
                    <div class="v-icon-box">
                        <i class="fas {{ $coupon->type == 'percent' ? 'fa-percentage' : 'fa-wallet' }}"></i>
                    </div>
                    <div class="v-perc">
                        @if($coupon->type == 'percent')
                            {{ $coupon->discount_amount }}%
                        @else
                            {{ number_format($coupon->discount_amount / 1000, 0) }}K
                        @endif
                    </div>
                </div>
                <div class="v-right">
                    <span class="v-tag" style="background: {{ $coupon->type == 'percent' ? 'var(--primary)' : '#6236ff' }}">
                        {{ $coupon->type == 'percent' ? 'Giảm %' : 'Giảm trực tiếp' }}
                    </span>
                    <h3 class="v-name">{{ $coupon->name }}</h3>
                    <p class="v-desc">Cho đơn hàng từ <strong>{{ number_format($coupon->min_order_amount) }}₫</strong>. Sử dụng mã <strong>{{ $coupon->code }}</strong>.</p>
                    <div class="v-footer">
                        <div class="v-expiry">
                            <i class="far fa-clock"></i> {{ Carbon\Carbon::parse($coupon->expiry_date)->format('d/m/Y') }}
                        </div>
                        <button class="v-copy-btn" onclick="copyCode(this, '{{ $coupon->code }}')">SAO CHÉP</button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 empty-state" data-aos="zoom-in">
            <i class="fas fa-box-open"></i>
            <h3 class="fw-950 text-dark">CHƯA CÓ VOUCHER PHÙ HỢP</h3>
            <p class="text-muted fw-600">Hãy thử tìm kiếm với từ khóa khác hoặc quay lại sau.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-5 d-flex justify-content-center">
        {{ $coupons->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1200, once: true });

    function copyCode(btn, code) {
        navigator.clipboard.writeText(code).then(() => {
            const originalText = btn.innerText;
            btn.innerText = 'ĐÃ LẤY MÃ!';
            btn.classList.add('copied');
            
            setTimeout(() => {
                btn.innerText = originalText;
                btn.classList.remove('copied');
            }, 2000);
        });
    }
</script>
@endsection
