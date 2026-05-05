@extends('frontend.layouts.app')

@section('title', $title ?? 'Khám phá sản phẩm')

@section('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* Ultra-Premium Listing Layout */
    .cat-banner { 
        position: relative;
        background: url('{{ asset("frontend_assets/images/" . (isset($category) ? "category.png" : "all_products.png")) }}') no-repeat center center;
        background-size: cover;
        border-radius: 30px; 
        padding: 80px 40px; 
        text-align: center;
        margin-bottom: 50px; 
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: 0 40px 80px rgba(0,0,0,0.15);
    }
    .cat-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.6) 100%);
        backdrop-filter: blur(4px);
        z-index: 1;
    }
    .cat-banner h1 { position: relative; z-index: 2; font-size: 48px; font-weight: 950; letter-spacing: -2px; margin-bottom: 20px; color: #fff; text-transform: uppercase; text-shadow: 0 5px 20px rgba(0,0,0,0.5); }
    .cat-banner p { position: relative; z-index: 2; font-size: 16px; color: rgba(255,255,255,0.9); max-width: 700px; margin: 0 auto; line-height: 1.8; font-weight: 600; }
    
    .cat-breadcrumb { display: flex; gap: 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; opacity: 0.8; }
    .cat-breadcrumb a { color: #fff; text-decoration: none; }
    .cat-breadcrumb span { color: var(--primary); }

    .lst-grid { display: grid; grid-template-columns: 320px 1fr; gap: 40px; }
    @media (max-width: 991px) { .lst-grid { grid-template-columns: 1fr; } .lst-sidebar { display: none; } }

    /* Modern Glassmorphic Sidebar */
    .lst-sidebar { position: sticky; top: 110px; height: fit-content; }
    .f-side-card { background: rgba(255,255,255,0.9); backdrop-filter: blur(15px); border-radius: 26px; padding: 35px; border: 1px solid #f0f2f5; box-shadow: 0 15px 35px rgba(0,0,0,0.02); }
    .f-title { font-size: 14px; font-weight: 900; text-transform: uppercase; letter-spacing: 1.5px; color: #1a1a1a; margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between; }
    .f-title i { color: var(--primary); }

    .f-group { margin-bottom: 35px; }
    .f-label { font-size: 16px; font-weight: 900; color: #111; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; }
    .f-label::after { content: ''; height: 2px; flex-grow: 1; background: #f0f2f5; margin-left: 15px; }

    .f-list { list-style: none; padding: 0; margin: 0; }
    .f-list li { margin-bottom: 14px; }
    .f-list a { display: flex; align-items: center; justify-content: space-between; color: #444; font-size: 14.5px; font-weight: 600; text-decoration: none; transition: 0.3s; }
    .f-list a:hover, .f-list a.active { color: var(--primary); transform: translateX(5px); }
    .f-count { font-size: 11px; font-weight: 800; color: #a0a0a0; background: #f8f9fb; padding: 3px 10px; border-radius: 8px; }
    .f-list a.active .f-count { background: var(--primary); color: #fff; }

    /* Price Range Enhancement */
    .f-price-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .f-price-grid input { background: #f8f9fb; border: 1.5px solid #eef1f5; border-radius: 12px; padding: 12px; font-size: 13px; font-weight: 700; width: 100%; outline: none; transition: 0.3s; }
    .f-price-grid input:focus { border-color: var(--primary); background: #fff; box-shadow: 0 8px 20px rgba(0,102,255,0.05); }

    .btn-f-apply { background: var(--primary); color: #fff; border: none; width: 100%; border-radius: 12px; padding: 14px; font-weight: 950; font-size: 13px; margin-top: 15px; box-shadow: 0 12px 25px rgba(0,102,255,0.25); transition: 0.4s; text-transform: uppercase; letter-spacing: 0.5px; }
    .btn-f-apply:hover { background: #000; transform: translateY(-3px); }

    .btn-clear-all { display: block; text-align: center; color: #999; font-size: 12px; font-weight: 800; margin-top: 25px; text-decoration: none; transition: 0.3s; }
    .btn-clear-all:hover { color: #f44336; }

    /* Main Listing Refinement */
    .lst-head { 
        background: #fff; 
        border-radius: 20px; 
        padding: 15px 30px; 
        margin-bottom: 35px; 
        display: flex; 
        align-items: center; 
        justify-content: space-between; 
        border: 1px solid #f0f2f5;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }
    .lst-head-info h2 { font-size: 18px; font-weight: 950; margin: 0; color: #111; text-transform: uppercase; }
    .lst-head-info p { font-size: 12px; color: #999; margin: 5px 0 0; font-weight: 600; }

    .sort-box select { 
        border-radius: 12px; 
        font-size: 13px; 
        font-weight: 800; 
        border: 1.5px solid #f0f2f5; 
        background-color: #f8f9fb; 
        padding: 10px 40px 10px 20px; 
        cursor: pointer;
        transition: 0.3s;
    }
    .sort-box select:focus { border-color: var(--primary); background: #fff; }

    .col-lg-4 { flex: 0 0 auto; width: 33.33333333%; }
    @media (max-width: 1400px) { .col-lg-4 { width: 33.333%; } }
    @media (max-width: 1199px) { .col-lg-4 { width: 50%; } }
    @media (max-width: 767px) { .col-lg-4 { width: 100%; } }

    .luxury-pagination .pagination { gap: 10px; }
    .luxury-pagination .page-link { border: 1.5px solid #f0f2f5; background: #fff; color: #222; font-weight: 900; border-radius: 14px !important; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; transition: 0.4s; }
    .luxury-pagination .page-item.active .page-link { background: var(--primary); color: #fff; border-color: var(--primary); box-shadow: 0 12px 25px rgba(0,102,255,0.3); }
    .luxury-pagination .page-link:hover { transform: translateY(-5px); border-color: var(--primary); color: var(--primary); }
</style>
@endsection

@section('content')
<div class="container ">
    <div class="site-breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        @if(isset($category))
            @if($category->parent)
                <a href="{{ route('category.show', $category->parent->slug) }}">{{ $category->parent->name }}</a>
                <i class="fas fa-chevron-right"></i>
            @endif
            <span class="active">{{ $category->name }}</span>
        @else
            <span class="active">Tất cả sản phẩm</span>
        @endif
    </div>
    <!-- Category Hero Banner -->
    <div class="cat-banner" data-aos="zoom-out" data-aos-duration="2000">
        <h1>{{ $title }}</h1>
        <p>{{ $category?->description ?? 'Khám phá vũ trụ công nghệ với những siêu phẩm mạnh mẽ nhất được tuyển chọn kỹ lưỡng.' }}</p>
    </div>

    <div class="lst-grid">
        <!-- Sidebar Filters -->
        <aside class="lst-sidebar" data-aos="fade-right">
            <div class="f-side-card">
                <div class="f-title">BỘ LỌC THÔNG MINH <i class="fas fa-microchip"></i></div>
                
                <!-- Category Tree -->
                <div class="f-group">
                    <span class="f-label">Danh mục</span>
                    <ul class="f-list">
                        <li>
                            <a href="{{ route('products.all') }}" class="{{ !isset($category_slug) ? 'active' : '' }}">
                                <span>Tất cả sản phẩm</span>
                            </a>
                        </li>
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('category.show', $cat->slug) }}" class="{{ (isset($category_slug) && $category_slug == $cat->slug) ? 'active' : '' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="f-count">{{ $cat->products_count ?? count($cat->products) }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Price Range -->
                <div class="f-group">
                    <span class="f-label">Khoảng giá (₫)</span>
                    <div class="f-price-grid">
                        <input type="number" id="min_p" placeholder="Tố thiểu" value="{{ request('min_p') }}">
                        <input type="number" id="max_p" placeholder="Tối đa" value="{{ request('max_p') }}">
                    </div>
                    <button class="btn-f-apply" onclick="applyFilters()">LỌC THEO GIÁ</button>
                </div>

                <!-- Brand Logos/Checks -->
                <div class="f-group">
                    <span class="f-label">Thương hiệu</span>
                    <div class="f-list d-flex flex-wrap gap-2">
                        @foreach($brands as $brand)
                        <div class="brand-check">
                            <input class="form-check-input d-none brand-filter-check" type="checkbox" value="{{ $brand->id }}" id="br{{ $brand->id }}" onchange="applyFilters()">
                            <label class="btn btn-outline-light text-dark fw-800 py-2 px-3 border-2" for="br{{ $brand->id }}" style="border-radius: 12px; font-size: 12px;">
                                {{ $brand->name }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('category.show', $category_slug ?? '') }}" class="btn-clear-all">
                    <i class="fas fa-undo me-1"></i> DỌN DẸP TẤT CẢ BỘ LỌC
                </a>
            </div>
        </aside>

        <!-- Main Listing -->
        <main class="lst-main" data-aos="fade-up">
            <div class="lst-head">
                <div class="lst-head-info">
                    <h2>Danh sách sản phẩm</h2>
                    <p>Hiển thị {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} của {{ $products->total() }} kết quả</p>
                </div>
                <div class="sort-box d-none d-md-flex align-items-center gap-3">
                    <span class="small fw-950 text-muted">SẮP XẾP THEO:</span>
                    <select class="form-select shadow-none" onchange="applySort(this.value)">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                    </select>
                </div>
            </div>

            <div class="row g-4 ListingGrid">
                @forelse($products as $product)
                <div class="col-lg-4">
                    @include('frontend.products.part_card', ['product' => $product])
                </div>
                @empty
                <div class="col-12 text-center py-5" data-aos="zoom-in">
                    <div class="display-1 text-light mb-4"><i class="fas fa-box-open"></i></div>
                    <h3 class="fw-950 text-dark">RẤT TIẾC, KHÔNG CÓ KẾT QUẢ</h3>
                    <p class="text-muted">Chúng tôi chưa tìm thấy sản phẩm nào phù hợp với các tiêu chí lọc của bạn.</p>
                    <a href="{{ route('products.all') }}" class="btn btn-primary px-5 rounded-pill mt-4 fw-900 shadow-lg">XEM TOÀN BỘ SẢN PHẨM</a>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
            <div class="mt-5 d-flex justify-content-center luxury-pagination">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </main>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });

    function applyFilters() {
        let url = new URL(window.location.href);
        let params = url.searchParams;

        // Search Keyword
        let q = "{{ request('q') }}";
        if(q) params.set('q', q);

        // Price
        let min = $('#min_p').val();
        let max = $('#max_p').val();
        if(min) params.set('min_p', min); else params.delete('min_p');
        if(max) params.set('max_p', max); else params.delete('max_p');

        // Brands
        let brands = [];
        $('.brand-filter-check:checked').each(function() {
            brands.push($(this).val());
        });
        
        params.delete('brands[]'); // Clear old
        brands.forEach(b => {
            params.append('brands[]', b);
        });

        // Current sort should be kept
        let sort = "{{ request('sort', 'newest') }}";
        params.set('sort', sort);

        window.location.href = url.pathname + '?' + params.toString();
    }

    function applySort(val) {
        let url = new URL(window.location.href);
        url.searchParams.set('sort', val);
        window.location.href = url.pathname + '?' + url.searchParams.toString();
    }

    // Initialize brand checks
    $(document).ready(function() {
        let url = new URL(window.location.href);
        let brands = url.searchParams.getAll('brands[]');
        brands.forEach(b => {
             let chk = $(`.brand-filter-check[value="${b}"]`);
             chk.prop('checked', true);
             chk.next('label').addClass('active btn-primary text-white').removeClass('btn-outline-light text-dark');
        });
        
        $('.brand-filter-check').on('change', function() {
            if($(this).is(':checked')) {
                $(this).next('label').addClass('active btn-primary text-white').removeClass('btn-outline-light text-dark');
            } else {
                $(this).next('label').removeClass('active btn-primary text-white').addClass('btn-outline-light text-dark');
            }
        });
    });
</script>
<style>
    /* Styling for brand buttons */
    .brand-check label.active { border-color: var(--primary) !important; box-shadow: 0 8px 15px rgba(0,102,255,0.2) !important; }
</style>
@endsection

