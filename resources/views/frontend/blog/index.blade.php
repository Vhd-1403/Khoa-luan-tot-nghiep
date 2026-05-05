@extends('frontend.layouts.app')

@section('title', 'Tin tức & Ưu đãi - ')

@section('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* Ultra-Premium Blog UI */
    .blog-header { 
        position: relative;
        background: url('{{ asset("frontend_assets/images/tech_blog.png") }}') no-repeat center center;
        background-size: cover;
        border-radius: 30px; 
        padding: 90px 40px; 
        text-align: center; 
        margin-bottom: 50px; 
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: 0 40px 80px rgba(0,0,0,0.15);
    }
    .blog-header::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.6) 100%);
        backdrop-filter: blur(4px);
        z-index: 1;
    }
    .blog-header h1 { position: relative; z-index: 2; font-size: 52px; font-weight: 950; letter-spacing: -2px; margin-bottom: 20px; color: #fff; text-transform: uppercase; text-shadow: 0 5px 20px rgba(0,0,0,0.5); }
    .blog-header p { position: relative; z-index: 2; font-size: 16px; color: rgba(255,255,255,0.9); max-width: 700px; margin: 0 auto; line-height: 1.8; font-weight: 600; }

    /* Glassmorphism Filter Bar */
    .blog-filter-bar { 
        background: rgba(255,255,255,0.8);
        backdrop-filter: blur(25px);
        border-radius: 20px; 
        padding: 18px 35px; 
        margin-bottom: 40px; 
        border: 1px solid rgba(255,255,255,0.5); 
        display: flex; 
        align-items: center; 
        justify-content: space-between; 
        gap: 30px; 
        flex-wrap: wrap; 
        box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        margin-top: -30px;
        position: relative;
        z-index: 10;
    }
    .blog-search-box { position: relative; flex-grow: 1; min-width: 320px; }
    .blog-search-box input { 
        border-radius: 12px; 
        border: 1.5px solid #eef1f5; 
        font-size: 15px; 
        padding: 14px 50px 14px 25px; 
        width: 100%; 
        transition: 0.5s; 
        background: #fff;
        color: #1a1a1a;
        font-weight: 600;
    }
    .blog-search-box i { position: absolute; right: 25px; top: 50%; transform: translateY(-50%); color: var(--primary); font-size: 18px; }
    .blog-search-box input:focus { border-color: var(--primary); outline: none; box-shadow: 0 15px 30px rgba(0,102,255,0.12); }

    .view-toggles { display: flex; gap: 12px; background: #f0f3f7; padding: 6px; border-radius: 14px; }
    .btn-toggle { border: none; background: transparent; color: #777; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; transition: 0.4s; cursor: pointer; font-size: 18px; }
    .btn-toggle.active { background: #fff; color: var(--primary); box-shadow: 0 8px 20px rgba(0,0,0,0.1); transform: scale(1.05); }

    /* Ultra Blog Card */
    .blog-card { background: #fff; border-radius: 28px; overflow: hidden; transition: 0.5s cubic-bezier(0.19, 1, 0.22, 1); border: 1px solid #f2f4f7; height: 100%; display: flex; flex-direction: column; position: relative; }
    .blog-card:hover { transform: translateY(-15px); border-color: var(--primary); box-shadow: 0 40px 80px rgba(0,102,255,0.15); }
    
    .blog-img { position: relative; overflow: hidden; }
    .blog-img img { width: 100%; height: 100%; object-fit: cover; transition: 1.2s cubic-bezier(0.19, 1, 0.22, 1); }
    .blog-card:hover .blog-img img { transform: scale(1.1) rotate(1deg); }
    
    .blog-cat { position: absolute; top: 20px; left: 20px; background: var(--primary); color: #fff; padding: 7px 16px; border-radius: 12px; font-size: 11px; font-weight: 950; text-transform: uppercase; z-index: 2; box-shadow: 0 10px 25px rgba(0,102,255,0.4); }
    
    .blog-body { padding: 35px; flex-grow: 1; display: flex; flex-direction: column; }
    .blog-meta { display: flex; align-items: center; gap: 20px; font-size: 13px; color: #a0a0a0; font-weight: 700; margin-bottom: 20px; }
    .blog-meta span { display: flex; align-items: center; gap: 8px; }
    .blog-meta i { color: var(--primary); font-size: 15px; }
    
    .blog-card h3 { font-size: 22px; font-weight: 900; line-height: 1.4; margin-bottom: 18px; letter-spacing: -0.8px; }
    .blog-card h3 a { color: #111; text-decoration: none; transition: 0.3s; }
    .blog-card h3 a:hover { color: var(--primary); }
    
    .blog-desc { font-size: 15px; color: #555; line-height: 1.8; margin-bottom: 30px; flex-grow: 1; font-weight: 500; }
    
    .btn-read { font-size: 14px; font-weight: 900; text-decoration: none; display: flex; align-items: center; gap: 10px; color: var(--primary); transition: 0.4s; padding-top: 20px; border-top: 2px solid #f8f9fb; width: 100%; text-transform: uppercase; letter-spacing: 1px; }
    .btn-read i { transition: 0.4s; }
    .btn-read:hover { gap: 15px; color: #000; }
    .btn-read:hover i { transform: translateX(8px); }

    /* Grid View Styles */
    .blog-grid-view .blog-img { height: 260px; }

    /* List View Styles */
    .blog-list-view .blog-card { flex-direction: row; }
    .blog-list-view .blog-img { width: 420px; height: auto; min-height: 280px; flex-shrink: 0; }
    .blog-list-view .blog-body { padding: 40px 55px; }
    .blog-list-view .blog-card h3 { font-size: 28px; }
    .blog-list-view .blog-desc { font-size: 16px; max-width: 900px; }

    @media (max-width: 1199px) { .blog-list-view .blog-img { width: 350px; } }
    @media (max-width: 768px) {
        .blog-list-view .blog-card { flex-direction: column; }
        .blog-list-view .blog-img { width: 100%; height: 240px; }
        .blog-list-view .blog-body { padding: 30px; }
        .blog-header h1 { font-size: 36px; }
        .blog-header { padding: 60px 25px; }
    }

    .empty-state { padding: 120px 0; text-align: center; }
    .empty-state i { font-size: 100px; color: #eee; margin-bottom: 30px; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="site-breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span class="active">Tin tức công nghệ</span>
    </div>

    <div class="blog-header" data-aos="zoom-out" data-aos-duration="2000">
        <h1>BÁO CHÍ CÔNG NGHỆ</h1>
        <p>Cập nhật những chuyển động mới nhất của giới công nghệ. Phân tích sâu sắc, đánh giá khách quan và kiến thức chuyên sâu tại .</p>
    </div>

    <!-- Filter Bar -->
    <div class="blog-filter-bar" data-aos="fade-up">
        <div class="blog-search-box">
            <form action="{{ route('blog.index') }}" method="GET">
                <input type="text" name="keyword" placeholder="Tìm kiếm bài viết, tin tức..." value="{{ request('keyword') }}">
                <i class="fas fa-search"></i>
            </form>
        </div>
        <div class="view-toggles d-none d-md-flex">
            <button class="btn-toggle active" id="view-grid" title="Dạng lưới"><i class="fas fa-th-large"></i></button>
            <button class="btn-toggle" id="view-list" title="Dạng danh sách"><i class="fas fa-bars"></i></button>
        </div>
    </div>

    <div id="blog-listing-container" class="row g-5 blog-grid-view">
        @forelse($blogs as $blog)
        <div class="col-lg-4 col-md-6 blog-col" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 150 }}">
            <article class="blog-card">
                <div class="blog-img">
                    <img src="{{ Str::startsWith($blog->thumbnail, 'http') ? $blog->thumbnail : asset('storage/' . $blog->thumbnail) }}" alt="{{ $blog->title }}">
                    <div class="blog-cat">Technology</div>
                </div>
                <div class="blog-body">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> {{ $blog->created_at->format('d/m/Y') }}</span>
                        <span><i class="far fa-user"></i> {{ $blog->author->name ?? 'ADMIN' }}</span>
                    </div>
                    <h3><a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a></h3>
                    <div class="blog-desc">
                        {{ Str::limit(strip_tags($blog->summary ?? $blog->content), request('keyword') ? 250 : 130) }}
                    </div>
                    <a href="{{ route('blog.show', $blog->slug) }}" class="btn-read">
                        XEM CHI TIẾT <i class="fas fa-long-arrow-alt-right"></i>
                    </a>
                </div>
            </article>
        </div>
        @empty
        <div class="col-12 empty-state" data-aos="fade-in">
            <i class="fas fa-terminal"></i>
            <h3 class="fw-950 text-dark">KHÔNG TÌM THẤY DỮ LIỆU</h3>
            <p class="text-muted fw-500">Thử tìm kiếm với từ khóa khác hoặc quay lại danh sách đầy đủ.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-5 d-flex justify-content-center">
        {{ $blogs->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1200, once: true });

    $(document).ready(function() {
        // Toggle Views
        $('#view-grid').on('click', function() {
            $('.btn-toggle').removeClass('active');
            $(this).addClass('active');
            $('#blog-listing-container').removeClass('blog-list-view').addClass('blog-grid-view');
            $('.blog-col').removeClass('col-lg-12').addClass('col-lg-4');
        });

        $('#view-list').on('click', function() {
            $('.btn-toggle').removeClass('active');
            $(this).addClass('active');
            $('#blog-listing-container').removeClass('blog-grid-view').addClass('blog-list-view');
            $('.blog-col').removeClass('col-lg-4').addClass('col-lg-12');
        });
    });
</script>
@endsection
