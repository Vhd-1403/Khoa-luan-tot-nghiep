@extends('frontend.layouts.app')

@section('title', 'Trang chủ')

@section('styles')
<style>
    /* Premium Hero Layout Modernized */
    /* Premium Hero Layout Modernized */
    .hp-hero { gap: 0; margin-top: 25px; margin-bottom: 45px; border-radius: 16px; overflow: hidden; height: 500px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); display: flex; align-items: stretch; border: 1px solid rgba(0,0,0,0.05); }
    
    .hp-sidebar { 
        width: 260px; 
        background: #fff; 
        padding: 20px; 
        flex-shrink: 0; 
        border-right: 1px solid #f0f0f0;
        position: relative;
        z-index: 10;
        height: 100%;
    }
    .hp-cat-grid { 
        display: flex; 
        flex-direction: column; 
        gap: 2px; 
        max-height: 400px; 
        overflow-y: auto; 
        scrollbar-width: thin; 
        scrollbar-color: #f0f0f0 transparent;
        padding-right: 5px;
    }
    .hp-cat-grid::-webkit-scrollbar { width: 4px; }
    .hp-cat-grid::-webkit-scrollbar-track { background: transparent; }
    .hp-cat-grid::-webkit-scrollbar-thumb { background: #f0f0f0; border-radius: 10px; }
    .hp-cat-grid::-webkit-scrollbar-thumb:hover { background: #e0e0e0; }
    .hp-cat-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        text-decoration: none;
        color: #333;
        font-size: 13.5px;
        font-weight: 700;
        border-radius: 8px;
        transition: 0.3s;
        background: transparent;
    }
    .hp-cat-card i { 
        font-size: 18px; 
        width: 24px; 
        text-align: center; 
        color: var(--primary); 
        opacity: 0.7;
        transition: 0.3s;
    }
    .hp-cat-card img { width: 22px; height: 22px; object-fit: contain; }
    .hp-cat-card:hover { 
        background: var(--primary-light); 
        color: var(--primary); 
        transform: translateX(4px);
    }
    .hp-cat-card:hover i { opacity: 1; transform: scale(1.1); }

    .hp-slide-box { flex-grow: 1; min-width: 0; background: #eee; border-radius: 0; overflow: hidden; position: relative; margin: 0 20px; }
    .hp-slider div { height: 100%; position: relative; }
    .hp-slider img { width: 100%; height: 100%; object-fit: cover; transition: 0.8s; }
    .hp-slider .slick-list, .hp-slider .slick-track { height: 100%; }
    
    /* Modern Slider Controls */
    .hp-slider .slick-prev, .hp-slider .slick-next { 
        z-index: 100; 
        width: 44px; 
        height: 44px; 
        background: rgba(255,255,255,0.8) !important; 
        border-radius: 50%;
        transition: 0.3s;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .hp-slider .slick-prev { left: 20px; }
    .hp-slider .slick-next { right: 20px; }
    .hp-slider .slick-prev:before, .hp-slider .slick-next:before { font-family: 'Font Awesome 6 Free' !important; font-weight: 900 !important; color: #000 !important; font-size: 18px !important; opacity: 1 !important; }
    .hp-slider .slick-prev:before { content: "\f060" !important; }
    .hp-slider .slick-next:before { content: "\f061" !important; }
    .hp-slider .slick-prev:hover, .hp-slider .slick-next:hover { background: #fff !important; transform: scale(1.1); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }

    .hp-promo-stack { 
        width: 320px; 
        display: flex;
        flex-direction: column; 
        gap: 20px; 
        flex-shrink: 0; 
        padding: 0;
    }
    .hp-promo-stack a { flex: 1; border-radius: 12px; overflow: hidden; display: block; border: 1px solid #eee; }
    .hp-promo-stack img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
    .hp-promo-stack a:hover img { transform: scale(1.05); }

    /* Flash Sale Slick Arrows */
    .fs-pan .slick-prev, .fs-pan .slick-next { width: 44px; height: 44px; background: rgba(255,255,255,1); border-radius: 50%; z-index: 10; transition: 0.3s; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #eee; }
    .fs-pan .slick-prev { left: -22px; }
    .fs-pan .slick-next { right: -22px; }
    .fs-pan .slick-prev:before, .fs-pan .slick-next:before { font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 18px; color: #000; opacity: 1; }
    .fs-pan .slick-prev:before { content: "\f060"; }
    .fs-pan .slick-next:before { content: "\f061"; }
    .fs-pan .slick-prev:hover, .fs-pan .slick-next:hover { background: var(--primary); transform: scale(1.1); }
    .fs-pan .slick-prev:hover:before, .fs-pan .slick-next:hover:before { color: #fff; }

    /* Values Section */
    .v-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-bottom: 50px; }
    .v-item { background: #fff; padding: 24px; border-radius: 20px; display: flex; align-items: center; gap: 20px; border: 1px solid rgba(0,0,0,0.05); transition: 0.3s; }
    .v-item:hover { transform: translateY(-3px); border-color: var(--primary); }
    .v-icon { width: 52px; height: 52px; border-radius: 14px; background: rgba(0,65,208,0.08); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }

    /* Flash Sale - Modern Red Style */
    .fs-pan { background: #fff; border-radius: 24px; padding: 40px; margin-bottom: 60px; border: 1px solid #eee; position: relative; overflow: visible; }
    .fs-hdr { margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between; }
    .fs-hdr h3 { font-size: 28px; font-weight: 900; color: var(--secondary); letter-spacing: -1px; margin: 0; display: flex; align-items: center; gap: 15px; }

    /* Trending Circle Modernized */
    .tr-box { display: flex; gap: 25px; overflow-x: auto; padding: 20px 0; scrollbar-width: none; }
    .tr-box::-webkit-scrollbar { display: none; }
    .tr-item { 
        flex-shrink: 0; 
        width: 140px; 
        text-align: center; 
        text-decoration: none; 
        color: #333;
        transition: 0.3s;
    }
    .tr-img-wrap {
        width: 120px;
        height: 120px;
        background: #fff;
        border-radius: 50%;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 15px rgba(0,0,0,0.04);
        transition: 0.4s;
        border: 2px solid #f8f8f8;
        overflow: hidden;
        position: relative;
    }
    .tr-img-wrap i { font-size: 36px; color: var(--primary); opacity: 0.8; }
    .tr-img-wrap img { width: 65%; height: 65%; object-fit: contain; }
    .tr-item:hover { transform: translateY(-8px); color: var(--primary); }
    .tr-item:hover .tr-img-wrap { 
        border-color: var(--primary-light);
        background: var(--primary-light);
    }
    .tr-name { font-size: 13.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }

    .section-spacer { margin-bottom: 70px !important; }
    .hero-spacer { margin-bottom: 45px !important; }
    
    /* Brand Slider Premium styling */
    .brand-slider-wrapper { padding: 20px 0; overflow: hidden; }
    .brand-item-ux { padding: 30px 20px; transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); border-radius: 16px; background: transparent; }
    .brand-item-ux:hover { background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transform: translateY(-5px); }
    .brand-logo-img { filter: grayscale(100%); opacity: 0.4; transition: 0.4s; }
    .brand-item-ux:hover .brand-logo-img { filter: grayscale(0%); opacity: 1; transform: scale(1.1); }
    
    .sc-head { margin-bottom: 40px; display: flex; align-items: center; justify-content: space-between; }
    .sc-head h4 { font-size: 24px; font-weight: 900; color: #1c1c1c; margin: 0; position: relative; }
    .btn-view-all { color: var(--primary); font-weight: 700; text-decoration: none; font-size: 13px; text-transform: uppercase; border-bottom: 2px solid transparent; transition: 0.3s; }
    .btn-view-all:hover { border-bottom-color: var(--primary); gap: 10px; }

    @media (max-width: 991px) {
        .hp-hero { height: auto; border-radius: 0; margin-top: 0; box-shadow: none; }
        .hp-sidebar, .hp-promo-stack { display: none !important; }
        .hp-slide-box { height: 220px; border-radius: 12px; margin: 0; }
        .v-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .v-item { padding: 15px; gap: 12px; border-radius: 12px; }
        .tr-img-wrap { width: 90px; height: 90px; }
        .tr-img-wrap i { font-size: 24px; }
    }
</style>
@endsection

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="hp-hero d-flex align-items-stretch">
        <aside class="hp-sidebar">
            <div class="px-1 pb-3 border-bottom d-flex align-items-center justify-content-between mb-4 text-muted">
                <span class="fw-800 uppercase small ls-1 opacity-50">KHÁM PHÁ DANH MỤC</span>
                <i class="fas fa-th-large"></i>
            </div>
            <div class="hp-cat-grid">
                @foreach($categories as $category)
                <a href="{{ route('category.show', $category->slug) }}" class="hp-cat-card">
                    @if($category->isFaIcon())
                        <i class="{{ $category->icon }}"></i>
                    @else
                        <img src="{{ $category->icon_url }}">
                    @endif
                    <span>{{ $category->name }}</span>
                </a>
                @endforeach
            </div>
        </aside>

        <div class="hp-slide-box mx-4">
            <div class="hp-slider w-100 h-100">
                @php $sliderBanners = $banners->where('position', 1); @endphp
                @foreach($sliderBanners as $b)
                @php $bannerImg = str_starts_with($b->image, 'http') ? $b->image : asset('storage/'.$b->image); @endphp
                <div class="h-100"><img src="{{ $bannerImg }}" class="w-100 h-100 object-fit-cover"></div>
                @endforeach
                @if($sliderBanners->isEmpty())
                <div class="h-100"><img src="https://picsum.photos/seed/slide/1200/400" class="w-100 h-100 object-fit-cover"></div>
                @endif
            </div>
        </div>

        <div class="hp-promo-stack d-none d-lg-flex">
            @php 
                $b2 = $banners->where('position', 2)->first(); 
                $b3 = $banners->where('position', 3)->first();
            @endphp
            
            @if($b2)
                @php $b2Img = str_starts_with($b2->image, 'http') ? $b2->image : asset('storage/'.$b2->image); @endphp
                <a href="{{ $b2->link ?? '#' }}"><img src="{{ $b2Img }}"></a>
            @else
                <img src="https://salt.tikicdn.com/cache/w750/ts/tikimsp/04/b8/47/40e4e69b3e157790e2fe9d02f5a0928e.png">
            @endif

            @if($b3)
                @php $b3Img = str_starts_with($b3->image, 'http') ? $b3->image : asset('storage/'.$b3->image); @endphp
                <a href="{{ $b3->link ?? '#' }}"><img src="{{ $b3Img }}"></a>
            @else
                <img src="https://salt.tikicdn.com/cache/w750/ts/tka/11/04/00/b846e499d306b3a9ccb20c2794ebf04f.png">
            @endif
        </div>
    </div>

    <!-- Values Area -->
    <div class="v-grid hero-spacer">
        <div class="v-item shadow-sm">
            <div class="v-icon"><i class="fas fa-truck-fast"></i></div>
            <div class="v-text"><h6 class="mb-0">Miễn phí vận chuyển</h6><span class="small opacity-50">Đơn hàng từ 500k</span></div>
        </div>
        <div class="v-item shadow-sm">
            <div class="v-icon"><i class="fas fa-certificate"></i></div>
            <div class="v-text"><h6 class="mb-0">Chính hãng 100%</h6><span class="small opacity-50">Bồi thường 200% nếu fake</span></div>
        </div>
        <div class="v-item shadow-sm">
            <div class="v-icon"><i class="fas fa-rotate-left"></i></div>
            <div class="v-text"><h6 class="mb-0">Đổi trả 30 ngày</h6><span class="small opacity-50">Thẻ đổi trả đi kèm</span></div>
        </div>
        <div class="v-item shadow-sm">
            <div class="v-icon"><i class="fas fa-headset"></i></div>
            <div class="v-text"><h6 class="mb-0">Hỗ trợ tận tâm</h6><span class="small opacity-50">Phục vụ bởi chuyên gia</span></div>
        </div>
    </div>

    <!-- Flash Sale -->
    @if(count($flashSales) > 0)
    <div class="fs-pan section-spacer">
        <div class="fs-hdr">
            <h3><i class="fas fa-bolt-lightning"></i> SIÊU SALE HÔM NAY</h3>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-danger rounded-pill px-3 py-2 animation-pulse">GIÁ SỐC MỖI NGÀY</span>
            </div>
        </div>
        <div class="fs-slider slick-modern">
            @foreach($flashSales as $product)
            <div class="px-2">@include('frontend.products.part_card', ['product' => $product, 'isFlash' => true])</div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Trending Circle -->
    <div class="mb-5 py-2 section-spacer">
        <div class="sc-head">
            <h4>XU HƯỚNG MUA SẮM</h4>
            <a href="#" class="btn-view-all">Xem tất cả <i class="fas fa-arrow-right-long"></i></a>
        </div>
        <div class="tr-box">
            @foreach($categories->take(12) as $c)
            <a href="{{ route('category.show', $c->slug) }}" class="tr-item">
                <div class="tr-img-wrap">
                    @if($c->isFaIcon())
                        <i class="{{ $c->icon }}"></i>
                    @else
                        <img src="{{ $c->icon_url }}">
                    @endif
                </div>
                <div class="tr-name">{{ $c->name }}</div>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Featured Products -->
    <div class="mb-6 section-spacer">
        <div class="sc-head">
            <h4>BỘ SƯU TẬP GỢI Ý</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('products.all') }}" class="btn-view-all">Xem tất cả <i class="fas fa-arrow-right-long"></i></a>
            </div>
        </div>
        <div class="row g-5">
            @foreach($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3 col-xl-2p4">@include('frontend.products.part_card', ['product' => $product])</div>
            @endforeach
        </div>
    </div>

    <div class="mb-6 bg-white rounded-5 shadow-sm border border-light section-spacer overflow-hidden">
        <div class="brand-slider-wrapper">
            <div class="brand-slider">
                @foreach($brands as $brand)
                <div class="px-3">
                    @php $brandLogo = str_starts_with($brand->logo, 'http') ? $brand->logo : asset('storage/'.$brand->logo); @endphp
                    <div class="brand-item-ux text-center">
                        <img src="{{ $brandLogo }}" 
                             class="img-fluid brand-logo-img mx-auto" 
                             style="max-height: 45px; pointer-events: none;" 
                             title="{{ $brand->name }}"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <span class="brand-fallback-text fw-800 text-muted small opacity-50" style="display: none;">{{ $brand->name }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Newsletter -->
    <div class="newsletter-pan bg-dark text-white p-5 py-6 rounded-5 mb-0 position-relative overflow-hidden" style="padding-top: 3.5rem !important; padding-bottom: 3.5rem !important; border: 1px solid rgba(255,255,255,0.05);">
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background: radial-gradient(circle at 20% 30%, var(--primary), transparent);"></div>
        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-6">
                <h2 class="fw-900 mb-2">ĐĂNG KÝ NHẬN ƯU ĐÃI</h2>
                <p class="text-white-50 mb-0">Đừng bỏ lỡ những bộ sưu tập Luxury mới nhất và voucher giảm giá đến 50% hàng tuần.</p>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                <form class="d-flex gap-2" onsubmit="alert('Cảm ơn bạn đã đăng ký nhận tin từ !'); this.reset(); return false;">
                    @csrf
                    <input type="email" class="form-control form-control-lg bg-white bg-opacity-10 border-0 text-white placeholder-white-50 rounded-4" placeholder="Nhập địa chỉ email của bạn..." required>
                    <button class="btn btn-primary px-5 rounded-4 shadow-lg">ĐĂNG KÝ</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        $('.hp-slider').slick({ dots: true, arrows: true, autoplay: true, autoplaySpeed: 4000, fade: true, cssEase: 'linear', pauseOnHover: false });
        $('.fs-slider').slick({ slidesToScroll: 1, slidesToShow: 5, arrows: true, dots: false, responsive: [ { breakpoint: 1200, settings: { slidesToShow: 4 } }, { breakpoint: 992, settings: { slidesToShow: 3 } }, { breakpoint: 576, settings: { slidesToShow: 2 } } ] });
        
        $('.brand-slider').slick({
            slidesToShow: 6,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 0,
            speed: 5000,
            cssEase: 'linear',
            arrows: false,
            dots: false,
            pauseOnHover: true,
            infinite: true,
            centerMode: true,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: { slidesToShow: 4 }
                },
                {
                    breakpoint: 768,
                    settings: { slidesToShow: 3 }
                },
                {
                    breakpoint: 480,
                    settings: { slidesToShow: 2 }
                }
            ]
        });
    });
</script>
@endsection
