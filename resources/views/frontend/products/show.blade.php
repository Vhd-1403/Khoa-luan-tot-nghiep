@extends('frontend.layouts.app')

@section('title', $product->name . ' ')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --p-blue: #0041d0;
            --p-blue-grad: linear-gradient(135deg, #0041d0 0%, #0066ff 100%);
            --p-slate: #1d1d1f;
            --p-gray: #86868b;
            --p-border: rgba(0, 0, 0, 0.08);
            --p-bg: #f5f5f7;
            --p-shadow-sm: 0 1px 4px rgba(0, 0, 0, 0.03);
            --p-shadow-md: 0 4px 12px rgba(0, 0, 0, 0.04);
            --p-shadow-lg: 0 8px 20px rgba(0, 0, 0, 0.06);
            --ai-grad: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }

        .hover-up { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-up:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important; }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        .placeholder-glow .placeholder {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        body {
            background: #f8fafc;
            color: var(--p-slate);
            font-family: 'Be Vietnam Pro', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── Container ─── */
        .pd-wrap {
            max-width: 1280px;
            margin: 0 auto;
            padding: 20px 20px 50px;
        }

        /* ─── Breadcrumb standardized ─── */

        /* ─── Main 2-col grid ─── */
        .pd-main {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 30px;
            align-items: start;
            margin-bottom: 40px;
        }

        @media(max-width:991px) {
            .pd-main {
                grid-template-columns: 1fr;
                gap: 35px;
            }
        }

        /* ─── Gallery ─── */
        .pd-gallery {
            position: sticky;
            top: 110px;
        }

        .pd-img-wrap {
            width: 100%;
            aspect-ratio: 1/1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #fff;
            border-radius: 24px;
            border: 1px solid var(--p-border);
            box-shadow: var(--p-shadow-md);
            cursor: zoom-in;
            transition: box-shadow .4s;
        }

        .pd-img-wrap:hover {
            box-shadow: var(--p-shadow-lg);
        }

        #mainImage {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .5s cubic-bezier(.16, 1, .3, 1);
        }

        .pd-thumbs {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            overflow-x: auto;
            padding: 4px 2px;
            scrollbar-width: none;
            justify-content: center;
        }

        .pd-thumbs::-webkit-scrollbar {
            display: none;
        }

        .pd-thumb {
            flex-shrink: 0;
            width: 76px;
            height: 76px;
            border-radius: 14px;
            border: 2px solid transparent;
            background: #fff;
            padding: 4px;
            cursor: pointer;
            transition: .3s;
            box-shadow: var(--p-shadow-sm);
        }

        .pd-thumb:hover {
            transform: translateY(-3px);
        }

        .pd-thumb.active {
            border-color: var(--p-blue);
            box-shadow: 0 6px 20px rgba(0, 65, 208, .15);
        }

        .pd-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 10px;
        }

        /* ─── Info Column ─── */
        .pd-info {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .pd-brand {
            font-size: 12px;
            font-weight: 700;
            color: var(--p-blue);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
            opacity: .8;
        }

        .pd-name {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -1px;
            color: #111;
            margin-bottom: 16px;
        }

        @media(max-width:768px) {
            .pd-name {
                font-size: 26px;
            }
        }

        .pd-rating {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--p-gray);
            margin-bottom: 20px;
        }

        .pd-stars {
            display: flex;
            gap: 3px;
            color: #ffb800;
            font-size: 15px;
        }

        /* Price */
        .pd-price-box {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #fff;
            border: 1px solid var(--p-border);
            border-radius: 18px;
            padding: 18px 22px;
            margin-bottom: 24px;
            box-shadow: var(--p-shadow-sm);
        }

        .pd-price-main {
            font-size: 32px;
            font-weight: 900;
            color: #d70018;
            letter-spacing: -1.5px;
        }

        .pd-price-old {
            font-size: 16px;
            text-decoration: line-through;
            color: var(--p-gray);
            font-weight: 500;
        }

        .pd-price-badge {
            background: #d70018;
            color: #fff;
            padding: 3px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            margin-top: 5px;
            display: inline-block;
        }

        /* Variants */
        .pd-section-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--p-slate);
            margin-bottom: 12px;
        }

        .pd-variants {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 10px;
            margin-bottom: 28px;
        }

        .pd-vtile {
            padding: 13px 12px;
            border: 1.5px solid var(--p-border);
            border-radius: 14px;
            cursor: pointer;
            text-align: center;
            font-weight: 600;
            font-size: 13px;
            transition: .25s;
            background: #fff;
        }

        .pd-vtile:hover {
            border-color: var(--p-blue);
            background: #f0f7ff;
        }

        .pd-vtile.active {
            border-color: var(--p-blue);
            color: var(--p-blue);
            background: #eff6ff;
            border-width: 2px;
            box-shadow: 0 4px 14px rgba(0, 65, 208, .1);
        }

        /* Promo */
        .pd-promo {
            border: 1.5px solid var(--p-blue);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .pd-promo-head {
            background: #eff6ff;
            padding: 11px 18px;
            color: var(--p-blue);
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1.5px solid var(--p-blue);
        }

        .pd-promo-body {
            background: #fff;
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pd-promo-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
        }

        .pd-promo-item i {
            color: #38a169;
            font-size: 17px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Qty */
        .pd-qty-row {
            display: flex;
            align-items: center;
            gap: 24px;
            margin-bottom: 28px;
        }

        .pd-qty-ctrl {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1.5px solid var(--p-border);
            border-radius: 14px;
            padding: 4px;
            height: 52px;
            box-shadow: var(--p-shadow-sm);
        }

        .pd-qty-btn {
            width: 42px;
            height: 100%;
            border: none;
            background: none;
            font-size: 20px;
            font-weight: 600;
            color: var(--p-slate);
            transition: .2s;
            border-radius: 10px;
            cursor: pointer;
        }

        .pd-qty-btn:hover {
            background: var(--p-bg);
        }

        .pd-qty-val {
            width: 46px;
            text-align: center;
            border: none;
            font-weight: 700;
            font-size: 16px;
            background: none;
            outline: none;
        }

        .pd-stock-info {
            font-size: 13px;
            font-weight: 600;
            color: var(--p-gray);
            line-height: 1.6;
        }

        /* Action Buttons */
        .pd-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 32px;
        }

        .btn-buynow {
            background: var(--p-blue-grad);
            color: #fff;
            border: none;
            border-radius: 16px;
            height: 62px;
            font-weight: 800;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: .3s;
            font-family: inherit;
        }

        .btn-buynow:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 65, 208, .15);
        }

        .btn-buynow b {
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .btn-buynow small {
            font-size: 11px;
            font-weight: 500;
            opacity: .85;
            margin-top: -2px;
        }

        .btn-addcart {
            background: #fff;
            color: var(--p-blue);
            border: 2.5px solid var(--p-blue);
            border-radius: 16px;
            height: 62px;
            font-weight: 800;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            cursor: pointer;
            transition: .3s;
            font-family: inherit;
        }

        .btn-addcart:hover {
            background: var(--p-blue);
            color: #fff;
            box-shadow: 0 8px 20px rgba(0, 65, 208, .1);
        }

        /* Trust / commitments */
        .pd-trust {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1px;
            background: var(--p-border);
            border: 1px solid var(--p-border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--p-shadow-sm);
        }

        .pd-trust-item {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff;
            padding: 20px;
            transition: .3s;
        }

        .pd-trust-item:hover {
            background: #fafafa;
        }

        .pd-trust-item i {
            font-size: 26px;
            color: var(--p-blue);
            flex-shrink: 0;
        }

        .pd-trust-title {
            font-weight: 800;
            font-size: 14px;
            line-height: 1.2;
            color: #111;
        }

        .pd-trust-desc {
            font-size: 12px;
            color: var(--p-gray);
            margin-top: 3px;
            font-weight: 500;
        }

        /* ─── Tabs / Description ─── */
        .pd-tabs-section {
            background: #fff;
            border-radius: 24px;
            border: 1px solid var(--p-border);
            padding: 36px;
            margin-bottom: 40px;
            box-shadow: var(--p-shadow-sm);
        }

        .pd-tab-nav {
            display: flex;
            gap: 36px;
            border-bottom: 2px solid #f1f5f9;
            margin-bottom: 28px;
        }

        .pd-tab-btn {
            padding-bottom: 16px;
            font-size: 17px;
            font-weight: 700;
            color: var(--p-gray);
            border: none;
            background: none;
            cursor: pointer;
            position: relative;
            transition: .3s;
            letter-spacing: -.3px;
            font-family: inherit;
        }

        .pd-tab-btn.active {
            color: var(--p-slate);
        }

        .pd-tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--p-blue);
            border-radius: 10px;
        }

        .pd-tab-body {
            font-size: 15.5px;
            color: #444;
            line-height: 1.85;
        }

        .pd-tab-body img {
            max-width: 100%;
            height: auto;
            border-radius: 14px;
            margin: 18px 0;
        }

        .pd-tab-body.d-none {
            display: none;
        }

        /* Specs */
        .pd-specs {
            border-radius: 14px;
            border: 1px solid var(--p-border);
            overflow: hidden;
        }

        .pd-spec-row {
            display: flex;
            border-bottom: 1px solid var(--p-border);
            transition: .2s;
        }

        .pd-spec-row:hover {
            background: #f8fafc;
        }

        .pd-spec-row:last-child {
            border-bottom: none;
        }

        .pd-spec-k {
            width: 36%;
            background: #f1f5f9;
            padding: 16px 22px;
            font-weight: 700;
            color: #475569;
            font-size: 13.5px;
        }

        .pd-spec-v {
            width: 64%;
            padding: 16px 22px;
            font-weight: 600;
            font-size: 13.5px;
            color: var(--p-slate);
        }

        /* ─── Reviews ─── */
        .pd-reviews-section {
            background: #fff;
            border-radius: 24px;
            border: 1px solid var(--p-border);
            padding: 36px;
            margin-bottom: 40px;
            box-shadow: var(--p-shadow-sm);
        }

        .pd-section-title {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.5px;
            margin-bottom: 28px;
            padding-bottom: 18px;
            border-bottom: 1.5px solid var(--p-border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pd-section-title::before {
            content: '';
            width: 5px;
            height: 22px;
            background: var(--p-blue);
            border-radius: 10px;
        }

        .pd-review-summary {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 40px;
            align-items: center;
            margin-bottom: 32px;
        }

        @media(max-width:576px) {
            .pd-review-summary {
                grid-template-columns: 1fr;
            }
        }

        .pd-rating-big {
            font-size: 64px;
            font-weight: 900;
            color: #111;
            line-height: 1;
        }

        .pd-review-item {
            padding: 24px 0;
            border-bottom: 1px solid var(--p-border);
        }

        .pd-review-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .pd-reviewer-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            color: #fff;
            background: var(--p-blue-grad);
            flex-shrink: 0;
        }

        /* Review Form */
        .pd-review-form-wrap {
            background: #fff;
            border: 1.5px solid var(--p-border);
            border-radius: 22px;
            padding: 28px;
            position: sticky;
            top: 110px;
            box-shadow: var(--p-shadow-sm);
        }

        .star-rate i {
            font-size: 26px;
            cursor: pointer;
            color: #e2e8f0;
            transition: .2s;
        }

        .star-rate i.active {
            color: #ffb800;
        }

        /* ─── Related ─── */
        .pd-related {
            margin-top: 10px;
        }

        .pd-related-title {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 28px;
            letter-spacing: -.8px;
            color: var(--p-slate);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pd-related-title::before {
            content: '';
            width: 5px;
            height: 26px;
            background: var(--p-blue);
            border-radius: 10px;
        }

        /* ─── Brand Row ─── */
        .pd-brand-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .pd-brand-logo {
            height: 28px;
            max-width: 80px;
            object-fit: contain;
            filter: grayscale(20%);
        }

        /* ─── Summary ─── */
        .pd-summary {
            font-size: 15px;
            color: var(--p-gray);
            line-height: 1.7;
            margin-bottom: 18px;
            margin-top: -4px;
            border-left: 3px solid var(--p-blue);
            padding-left: 14px;
        }

        /* ─── Quick Specs ─── */
        .pd-quick-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 22px;
        }

        .pd-qs-item {
            background: #f8fafc;
            border: 1px solid var(--p-border);
            border-radius: 10px;
            padding: 8px 14px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .pd-qs-key {
            font-size: 11px;
            font-weight: 700;
            color: var(--p-gray);
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .pd-qs-val {
            font-size: 13px;
            font-weight: 700;
            color: var(--p-slate);
        }

        /* ─── Animations ─── */
        .fade-in {
            animation: fadeIn .8s cubic-bezier(.16, 1, .3, 1) forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection

@section('content')
    @php $fv = $product->variants->first(); @endphp
    <div class="container">

        {{-- Breadcrumb standardized --}}
        <div class="site-breadcrumb fade-in">
            <a href="{{ route('home') }}">Trang chủ</a>
            <i class="fas fa-chevron-right"></i>
            @if($product->category && $product->category->parent)
                <a
                    href="{{ route('category.show', $product->category->parent->slug) }}">{{ $product->category->parent->name }}</a>
                <i class="fas fa-chevron-right"></i>
            @endif
            @if($product->category)
                <a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a>
                <i class="fas fa-chevron-right"></i>
            @endif
            <span class="active">{{ $product->name }}</span>
        </div>

        {{-- ══ Product Main Grid ══ --}}
        <div class="pd-main">

            {{-- Gallery --}}
            <div class="pd-gallery fade-in">
                <div class="pd-img-wrap" id="zoomArea">
                    <img id="mainImage" src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}">
                </div>
                <div class="pd-thumbs">
                    <div class="pd-thumb active" onclick="switchImg(this, '{{ $product->thumbnail_url }}')">
                        <img src="{{ $product->thumbnail_url }}" alt="Ảnh chính">
                    </div>
                    @foreach($product->images as $img)
                        <div class="pd-thumb" onclick="switchImg(this, '{{ $img->url }}')">
                            <img src="{{ $img->url }}" alt="Ảnh sản phẩm">
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Info Column --}}
            <div class="pd-info fade-in" style="animation-delay:.1s">

                {{-- Brand with logo --}}
                <div class="pd-brand-row">
                    @if($product->brand && $product->brand->logo)
                        <img src="{{ str_starts_with($product->brand->logo, 'http') ? $product->brand->logo : asset('storage/' . $product->brand->logo) }}"
                            alt="{{ $product->brand->name }}" class="pd-brand-logo">
                    @endif
                    <span class="pd-brand">{{ $product->brand->name ?? 'Modern Brand' }}</span>
                </div>

                <h1 class="pd-name">{{ $product->name }}</h1>

                {{-- Summary --}}
                @if($product->summary)
                    <p class="pd-summary">{!! $product->summary !!}</p>
                @endif

                @php
                    $avg = $product->reviews->avg('rating') ?? 5;
                    $totalStock = $product->variants->sum('stock');
                @endphp
                <div class="pd-rating">
                    <div class="pd-stars">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= $avg ? '-fill' : '' }}"></i>
                        @endfor
                    </div>
                    <span>{{ number_format($avg, 1) }} ({{ $product->review_count }} đánh giá)</span>
                    <span>•</span>
                    <span style="font-size:13px;font-weight:600;color:#888;"><i class="bi bi-bag-check"
                            style="color:#0041d0;"></i> Đã bán {{ number_format($soldCount) }}</span>
                    <span>•</span>
                    <span style="font-size:13px;font-weight:600;color:{{ $totalStock > 0 ? '#16a34a' : '#dc2626' }}">
                        {{ $totalStock > 0 ? 'Còn hàng' : 'Hết hàng' }}
                    </span>
                </div>

                {{-- Price --}}
                <div class="pd-price-box" id="priceBox">
                    @php
                        $displayPrice = $fv->sale_price ?? $fv->price ?? 0;
                        $oldPrice = ($fv->sale_price && $fv->price > 0) ? $fv->price : null;
                    @endphp
                    <span class="pd-price-main" id="priceDisplay">
                        {{ number_format($displayPrice, 0, ',', '.') }}₫
                    </span>
                    <div id="priceDiscountArea" class="{{ $oldPrice ? '' : 'd-none' }}">
                        <div class="pd-price-old" id="priceOld">
                            {{ $oldPrice ? number_format($oldPrice, 0, ',', '.') . '₫' : '' }}</div>
                        <span class="pd-price-badge" id="priceBadge">
                            @if($oldPrice)
                                -{{ round((($oldPrice - $displayPrice) / $oldPrice) * 100) }}%
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Quick Specs Strip --}}
                @php
                    $aggregatedSpecs = $product->aggregated_attributes;
                    $quickSpecs = $aggregatedSpecs->take(3);
                @endphp
                @if($quickSpecs->count() > 0)
                    <div class="pd-quick-specs">
                        @foreach($quickSpecs as $sk => $sv)
                            <div class="pd-qs-item">
                                <span class="pd-qs-key">{{ $sk }}</span>
                                <span class="pd-qs-val">{{ $sv }}</span>
                            </div>
                        @endforeach
                        @if($aggregatedSpecs->count() > 3)
                            <div class="pd-qs-item">
                                <span class="pd-qs-key" style="color:#0041d0;cursor:pointer;"
                                    onclick="showTab(document.querySelector('.pd-tab-btn:last-child'), 'specs'); document.getElementById('specs-tab').scrollIntoView({behavior:'smooth'});">Xem
                                    thêm →</span>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Variants --}}
                @if($product->variants->count() > 0)
                    <div class="mb-4">
                        <div class="pd-section-label">Chọn phiên bản</div>
                        <div class="pd-variants">
                            @foreach($product->variants as $v)
                                @php $vals = $v->attributeValues->pluck('value')->toArray(); @endphp
                                <div class="pd-vtile @if($fv && $fv->id == $v->id) active @endif" onclick="pickV(this)"
                                    data-id="{{ $v->id }}" data-sku="{{ $v->sku }}" data-stock="{{ $v->stock }}"
                                    data-price="{{ number_format($v->price, 0, ',', '.') }}₫"
                                    data-sale="{{ $v->sale_price ? number_format($v->sale_price, 0, ',', '.') . '₫' : '' }}"
                                    data-old="{{ $v->sale_price ? number_format($v->price, 0, ',', '.') . '₫' : '' }}"
                                    data-off="{{ ($v->sale_price && $v->price > 0) ? '-' . round((($v->price - $v->sale_price) / $v->price) * 100) . '%' : '' }}"
                                    data-img="{{ $v->variant_image_url }}" data-vspecs="{{ $v->specifications }}"
                                    data-attributes="{{ json_encode($v->attributeValues->mapWithKeys(fn($av) => [$av->attribute->name => $av->value])) }}">
                                    {{ implode(' / ', $vals) ?: 'Standard' }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Promo --}}
                <div class="pd-promo">
                    <div class="pd-promo-head">
                        <i class="bi bi-gift-fill"></i> KHUYẾN MÃI TỐT NHẤT
                    </div>
                    <div class="pd-promo-body">
                        <div class="pd-promo-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Sản phẩm chính hãng, đầy đủ hóa đơn VAT.</span>
                        </div>
                        <div class="pd-promo-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Bảo hành chính hãng 12 tháng tại các trung tâm bảo hành toàn quốc.</span>
                        </div>
                        <div class="pd-promo-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Giao hàng tận nơi, kiểm tra hàng trước khi thanh toán.</span>
                        </div>
                    </div>
                </div>

                {{-- Quantity --}}
                <div class="pd-section-label">Số lượng</div>
                <div class="pd-qty-row">
                    <div class="pd-qty-ctrl">
                        <button class="pd-qty-btn" onclick="adjQty(-1)">−</button>
                        <input type="text" id="finalQty" class="pd-qty-val" value="1" readonly>
                        <button class="pd-qty-btn" onclick="adjQty(1)">+</button>
                    </div>
                    <div class="pd-stock-info">
                        Mã: <span id="skuD">{{ $fv ? $fv->sku : 'N/A' }}</span><br>
                        <span id="stockD" class="{{ ($fv && $fv->stock > 0) ? 'text-success' : 'text-danger' }}">
                            {{ ($fv && $fv->stock > 0) ? 'Sẵn hàng (' . $fv->stock . ')' : 'Hết hàng' }}
                        </span>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="pd-actions">
                    <button class="btn-buynow" onclick="triggerBuyNow()">
                        <b>MUA NGAY</b>
                        <small>Giao tận nơi hoặc nhận tại cửa hàng</small>
                    </button>
                    <button class="btn-addcart" onclick="triggerAddToCart()">
                        <i class="bi bi-cart-plus" style="font-size:20px;"></i>
                        <span>THÊM GIỎ HÀNG</span>
                    </button>
                </div>

                {{-- Trust Badges --}}
                <div class="pd-trust">
                    <div class="pd-trust-item">
                        <i class="bi bi-truck"></i>
                        <div>
                            <div class="pd-trust-title">Giao siêu tốc 2h</div>
                            <div class="pd-trust-desc">Nội thành TP.HCM & Hà Nội</div>
                        </div>
                    </div>
                    <div class="pd-trust-item">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <div class="pd-trust-title">Bảo hành 12 tháng</div>
                            <div class="pd-trust-desc">Chính hãng tại VN</div>
                        </div>
                    </div>
                    <div class="pd-trust-item">
                        <i class="bi bi-arrow-repeat"></i>
                        <div>
                            <div class="pd-trust-title">Lỗi là đổi mới</div>
                            <div class="pd-trust-desc">Trong 30 ngày đầu tiên</div>
                        </div>
                    </div>
                    <div class="pd-trust-item">
                        <i class="bi bi-credit-card"></i>
                        <div>
                            <div class="pd-trust-title">Trả góp 0%</div>
                            <div class="pd-trust-desc">Qua thẻ tín dụng</div>
                        </div>
                    </div>
                </div>


                {{-- ══ Compact AI Smart Bundle (Sidebar) ══ --}}
                <div id="aiComboSidebar" class="mt-4 p-4 rounded-4 border border-light shadow-sm" style="display: none; background: #fff;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="p-2 rounded-3 text-white" style="background: var(--ai-grad);">
                            <i class="bi bi-stars"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark" style="font-size: 14px; line-height: 1.2;">Gợi ý bởi AI</div>
                            <small class="text-muted" style="font-size: 11px;">Món đồ bạn có thể cần</small>
                        </div>
                    </div>
                    
                    <div id="aiComboLoading" class="placeholder-glow">
                        <div class="d-flex gap-3 mb-3">
                            <div class="placeholder rounded-3" style="width: 60px; height: 60px;"></div>
                            <div class="flex-grow-1"><span class="placeholder col-8"></span><span class="placeholder col-5"></span></div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="placeholder rounded-3" style="width: 60px; height: 60px;"></div>
                            <div class="flex-grow-1"><span class="placeholder col-7"></span><span class="placeholder col-4"></span></div>
                        </div>
                    </div>

                    <div id="aiComboContent" class="d-flex flex-column gap-3">
                        {{-- Injected via JS --}}
                    </div>
                </div>

            </div>{{-- /pd-info --}}
        </div>{{-- /pd-main --}}

        {{-- ══ Tabs: Description & Specs ══ --}}
        <div class="pd-tabs-section fade-in">
            <div class="pd-tab-nav">
                <button class="pd-tab-btn active" onclick="showTab(this, 'desc')">Mô tả chi tiết</button>
                <button class="pd-tab-btn" onclick="showTab(this, 'specs')">Thông số kỹ thuật</button>
                <button class="pd-tab-btn d-none" id="vspecs-tab-btn" onclick="showTab(this, 'vspecs')">Thông tin phiên
                    bản</button>
            </div>
            <div id="desc-tab" class="pd-tab-body">
                {!! $product->description !!}
            </div>
            <div id="vspecs-tab" class="pd-tab-body d-none">
                <div id="variantExtraSpecs" style="padding: 20px 0;">
                    <div
                        style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px; border-bottom: 2px solid #f1f5f9; padding-bottom: 12px;">
                        <i class="fas fa-star" style="color: #f59e0b; font-size: 20px;"></i>
                        <h4
                            style="margin: 0; font-size: 18px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #1e293b;">
                            Đặc điểm phiên bản này</h4>
                    </div>
                    <div id="vExtraSpecsContent"
                        style="color: #475569; font-weight: 500; line-height: 1.8; font-size: 16px; white-space: pre-line; padding-left: 32px;">
                    </div>
                </div>
            </div>

            <div id="specs-tab" class="pd-tab-body d-none">
                {{-- Technical Specifications (Structured from Attributes) --}}
                @if($product->technicalSpecifications->count() > 0)
                    <div class="pd-specs">
                        <div class="pd-spec-row" style="background: var(--p-blue-grad); border: none; border-radius: 12px 12px 0 0; margin-bottom: 2px;">
                            <div class="pd-spec-k" style="background: transparent; color: white;">Thông số</div>
                            <div class="pd-spec-v" style="color: white;">Chi tiết</div>
                        </div>
                        @foreach($product->technicalSpecifications->groupBy(fn($val) => $val->attribute->name) as $attrName => $values)
                            <div class="pd-spec-row">
                                <div class="pd-spec-k">{{ $attrName }}</div>
                                <div class="pd-spec-v">{{ $values->pluck('value')->implode(', ') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Always keep specsDynamicArea to prevent JS errors, even if hidden --}}
                <div class="pd-specs {{ ($product->technicalSpecifications->count() > 0) ? 'd-none' : '' }}" id="specsDynamicArea">
                    {{-- Variant attributes will be injected here via JS --}}
                </div>
            </div>
        </div>


        {{-- ══ Reviews ══ --}}
        <div class="pd-reviews-section fade-in">
            <h2 class="pd-section-title">KHÁCH HÀNG ĐÁNH GIÁ</h2>

            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    {{-- Summary --}}
                    <div class="pd-review-summary mb-4">
                        <div class="text-center">
                            <div class="pd-rating-big">{{ number_format($avg, 1) }}</div>
                            <div class="pd-stars justify-content-center mt-2"
                                style="font-size:22px; display:flex; gap:4px; justify-content:center;">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $avg ? '-fill' : '' }}" style="color:#ffb800;"></i>
                                @endfor
                            </div>
                            <div class="text-muted mt-2" style="font-size:13px;font-weight:600;">Dựa trên
                                {{ $product->review_count }} đánh giá</div>
                        </div>
                        <div>
                            @php
                                $counts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
                                foreach ($reviews as $r) {
                                    if (isset($counts[$r->rating]))
                                        $counts[$r->rating]++;
                                }
                                $total = $product->review_count ?: 1;
                            @endphp
                            @for($i = 5; $i >= 1; $i--)
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span style="width:14px;font-size:13px;font-weight:700;">{{ $i }}</span>
                                    <i class="bi bi-star-fill" style="color:#ffb800;font-size:13px;"></i>
                                    <div class="progress flex-grow-1" style="height:7px; border-radius:10px;">
                                        <div class="progress-bar bg-warning"
                                            style="width:{{ ($counts[$i] / $total) * 100 }}%; border-radius:10px;"></div>
                                    </div>
                                    <span class="text-muted"
                                        style="width:32px;font-size:13px;">{{ round(($counts[$i] / $total) * 100) }}%</span>
                                </div>
                            @endfor
                        </div>
                    </div>

                    {{-- Review List --}}
                    <div>
                        @forelse($reviews as $r)
                            <div class="pd-review-item">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="pd-reviewer-avatar">{{ substr($r->user->name ?? 'K', 0, 1) }}</div>
                                    <div class="flex-grow-1">
                                        <span class="fw-bold d-block"
                                            style="font-size:15px;">{{ $r->user->name ?? 'Khách hàng' }}</span>
                                        <div style="display:flex;gap:3px;color:#ffb800;font-size:13px;">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= $r->rating ? '-fill' : '' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <span class="text-muted"
                                        style="font-size:13px;">{{ $r->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mb-0 text-secondary" style="font-size:15px;line-height:1.7;padding-left:58px;">
                                    {{ $r->comment }}</p>
                            </div>
                        @empty
                            <div class="text-center p-5 bg-light rounded-4">
                                <i class="bi bi-chat-dots" style="font-size:40px;opacity:.3;color:#888;"></i>
                                <p class="text-muted mt-3 mb-0">Chưa có đánh giá nào cho sản phẩm này.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Review Form --}}
                <div class="col-12 col-lg-4">
                    <div class="pd-review-form-wrap">
                        <h6 class="fw-bold mb-4" style="font-size:16px;">VIẾT ĐÁNH GIÁ</h6>
                        @auth
                            <form action="{{ route('review.store', $product->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <span class="d-block mb-2" style="font-size:13px;font-weight:700;">Đánh giá của bạn:</span>
                                    <div class="star-rate d-flex gap-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star-fill" onclick="rate({{ $i }})"
                                                style="font-size:26px;cursor:pointer;color:#e2e8f0;transition:.2s;"></i>
                                        @endfor
                                        <input type="hidden" name="rating" id="ratingVal" value="">
                                    </div>
                                </div>
                                <textarea name="comment" class="form-control bg-light border rounded-3 mb-3 p-3" rows="4"
                                    placeholder="Cảm nghĩ của bạn về sản phẩm..." required style="font-size:14px;"></textarea>
                                <button class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow-none">GỬI ĐÁNH GIÁ</button>
                            </form>
                        @else
                            <div class="text-center py-3">
                                <p class="text-muted mb-3" style="font-size:14px;">Vui lòng <b>đăng nhập</b> để thực hiện đánh
                                    giá sản phẩm này.</p>
                                <a href="{{ route('admin.login') }}"
                                    class="btn btn-outline-primary btn-sm px-4 rounded-pill fw-bold">Đăng nhập</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ Related Products ══ --}}
        @if($relatedProducts && $relatedProducts->count() > 0)
            <div class="pd-related fade-in">
                <h3 class="pd-related-title">SẢN PHẨM CÙNG DÒNG</h3>
                <div class="row g-3">
                    @foreach($relatedProducts as $rp)
                        <div class="col-6 col-md-3">
                            @include('frontend.products.part_card', ['product' => $rp])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>{{-- /pd-wrap --}}

    <input type="hidden" id="vID" value="{{ $fv->id ?? '' }}">
@endsection

@section('scripts')
    <script>
        // ── Image Zoom ──
        const gBox = document.getElementById('zoomArea');
        const mImg = document.getElementById('mainImage');
        if (gBox && mImg) {
            gBox.addEventListener('mousemove', e => {
                const r = gBox.getBoundingClientRect();
                const px = ((e.clientX - r.left) / r.width) * 100;
                const py = ((e.clientY - r.top) / r.height) * 100;
                mImg.style.transformOrigin = `${px}% ${py}%`;
                mImg.style.transform = 'scale(2.4)';
            });
            gBox.addEventListener('mouseleave', () => { mImg.style.transform = 'scale(1)'; });
        }

        // ── Thumbnail Switch ──
        function switchImg(el, src) {
            if (!src) return;
            document.querySelectorAll('.pd-thumb').forEach(t => t.classList.remove('active'));
            if (el) el.classList.add('active');
            const img = document.getElementById('mainImage');
            img.style.opacity = '0.3';
            setTimeout(() => { img.src = src; img.style.opacity = '1'; }, 150);
        }

        // ── Variant Pick ──
        function pickV(el) {
            document.querySelectorAll('.pd-vtile').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
            const d = el.dataset;
            document.getElementById('vID').value = d.id;

            // Update Prices
            const priceDisplay = document.getElementById('priceDisplay');
            const priceOld = document.getElementById('priceOld');
            const priceBadge = document.getElementById('priceBadge');
            const discountArea = document.getElementById('priceDiscountArea');

            priceDisplay.textContent = d.sale || d.price;

            if (d.sale) {
                discountArea.classList.remove('d-none');
                priceOld.textContent = d.old;
                priceBadge.textContent = d.off;
            } else {
                discountArea.classList.add('d-none');
                priceOld.textContent = '';
                priceBadge.textContent = '';
            }

            // Update SKU & Stock
            document.getElementById('skuD').textContent = d.sku;
            const stEl = document.getElementById('stockD');
            const inStock = parseInt(d.stock) > 0;
            stEl.textContent = inStock ? `Sẵn hàng (${d.stock})` : 'Hết hàng';
            stEl.className = inStock ? 'text-success' : 'text-danger';

            // Update Image if exists
            if (d.img && d.img !== '') switchImg(null, d.img);

            // Update Dynamic Specs Area
            const specsArea = document.getElementById('specsDynamicArea');
            const attrs = JSON.parse(d.attributes || '{}');
            let specsHtml = `
                <div class="pd-spec-row">
                    <div class="pd-spec-k">Thương hiệu</div>
                    <div class="pd-spec-v">{{ $product->brand->name ?? '' }}</div>
                </div>
                <div class="pd-spec-row">
                    <div class="pd-spec-k">Bảo hành</div>
                    <div class="pd-spec-v">12 tháng chính hãng</div>
                </div>
            `;

            for (const [key, val] of Object.entries(attrs)) {
                specsHtml += `
                    <div class="pd-spec-row">
                        <div class="pd-spec-k">${key}</div>
                        <div class="pd-spec-v">${val}</div>
                    </div>
                `;
            }
            if (specsArea) {
                specsArea.innerHTML = specsHtml;
            }

            // Update Variant Extra Specs Tab
            const vBtn = document.getElementById('vspecs-tab-btn');
            const vContent = document.getElementById('vExtraSpecsContent');
            if (d.vspecs && d.vspecs.trim() !== '') {
                vBtn.classList.remove('d-none');
                vContent.textContent = d.vspecs;
            } else {
                vBtn.classList.add('d-none');
                // If we are currently on the vspecs tab but it's now hidden, switch to specs
                if (vBtn.classList.contains('active')) {
                    document.querySelector('[onclick*="specs"]').click();
                }
            }
        }

        // ── Quantity ──
        function adjQty(v) {
            const el = document.getElementById('finalQty');
            let q = parseInt(el.value) + v;
            if (q < 1) q = 1;
            el.value = q;
        }

        // ── Tabs ──
        function showTab(btn, tid) {
            document.querySelectorAll('.pd-tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('.pd-tab-body').forEach(b => b.classList.add('d-none'));
            document.getElementById(tid + '-tab').classList.remove('d-none');
        }

        // ── Star Rating ──
        function rate(n) {
            document.querySelectorAll('.star-rate i').forEach((star, idx) => {
                star.style.color = idx < n ? '#ffb800' : '#e2e8f0';
            });
            document.getElementById('ratingVal').value = n;
        }

        // ── Add to Cart ──
        function triggerAddToCart() {
            const vid = document.getElementById('vID').value;
            const qty = document.getElementById('finalQty').value;
            if (!vid) { if (window.Swal) Swal.fire('Lỗi', 'Hãy chọn phiên bản!', 'warning'); return; }
            if (window.addToCart) {
                window.addToCart(vid, qty);
            } else {
                $.post("{{ route('cart.add') }}", { _token: "{{ csrf_token() }}", variant_id: vid, quantity: qty }, () => location.reload());
            }
        }

        // ── Buy Now ──
        function triggerBuyNow() {
            const vid = document.getElementById('vID').value;
            if (!vid) { if (window.Swal) Swal.fire('Lỗi', 'Hãy chọn phiên bản!', 'warning'); return; }
            $.post("{{ route('cart.add') }}", { _token: "{{ csrf_token() }}", variant_id: vid, quantity: document.getElementById('finalQty').value },
                () => location.href = "{{ route('checkout.index') }}"
            );
        }

        // ── AI Recommendation ──
        async function fetchAiRecommendations() {
            const aiSec = document.getElementById('aiComboSidebar');
            const aiLoading = document.getElementById('aiComboLoading');
            const aiContent = document.getElementById('aiComboContent');
            const productId = "{{ $product->id }}";

            try {
                aiSec.style.display = 'block';
                const response = await fetch(`/api/ai/recommend/${productId}`);
                const data = await response.json();

                if (Array.isArray(data) && data.length > 0) {
                    let html = '';
                    data.forEach((p, idx) => {
                        html += `
                        <div class="d-flex align-items-start gap-2 p-2 rounded-3 hover-light position-relative" style="transition:all .2s; border: 1px solid #f8fafc;">
                            <a href="${p.url}" class="flex-shrink-0 bg-light rounded-3 p-1" style="width: 64px; height: 64px;">
                                <img src="${p.image}" class="w-100 h-100 object-fit-contain" alt="${p.name}">
                            </a>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="${p.url}" class="text-decoration-none">
                                    <div class="text-dark fw-bold text-truncate" style="font-size: 13px;">${p.name}</div>
                                </a>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <div class="text-primary fw-bold" style="font-size: 13px;">${p.price}</div>
                                    <button onclick="addComboItemToCart('${p.variant_id}')" class="btn btn-sm p-0 text-primary hover-scale" title="Thêm vào giỏ">
                                        <i class="bi bi-plus-circle-fill" style="font-size: 18px;"></i>
                                    </button>
                                </div>
                                <div class="text-muted mt-1" style="font-size: 10px; line-height:1.2; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    ${p.reason}
                                </div>
                            </div>
                        </div>
                        `;
                    });
                    aiContent.innerHTML = html;
                    aiLoading.style.display = 'none';
                } else {
                    aiSec.style.display = 'none';
                }
            } catch (error) {
                console.error('AI Recommendation failed:', error);
                aiSec.style.display = 'none';
            }
        }

        function addComboItemToCart(vid) {
            if (!vid || vid === 'null') {
                if (window.Swal) Swal.fire('Lỗi', 'Sản phẩm này hiện đang hết hàng!', 'warning');
                return;
            }
            if (window.addToCart) {
                window.addToCart(vid, 1);
            } else {
                $.post("{{ route('cart.add') }}", {
                    _token: "{{ csrf_token() }}",
                    variant_id: vid,
                    quantity: 1
                }, (r) => {
                    // Update UI manually if global addToCart is missing
                    if (r.cart_count !== undefined) {
                        $('.cart-count').text(r.cart_count);
                        if (typeof loadMiniCart === 'function') loadMiniCart();
                    }

                    if (window.Swal) {
                        Swal.fire({
                            title: 'Thành công!',
                            text: 'Đã thêm sản phẩm vào giỏ hàng',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        location.reload();
                    }
                });
            }
        }

        // ── Init ──
        document.addEventListener('DOMContentLoaded', () => {
            fetchAiRecommendations();
            const activeV = document.querySelector('.pd-vtile.active');
            const firstV = document.querySelector('.pd-vtile');

            if (activeV) {
                pickV(activeV);
            } else if (firstV) {
                firstV.click();
            }
        });
    </script>
@endsection