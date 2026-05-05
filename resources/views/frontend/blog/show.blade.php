@extends('frontend.layouts.app')

@section('title', $blog->title . ' - ')

@section('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* Premium Blog Detail */
    .blog-detail-grid { display: grid; grid-template-columns: 1fr 350px; gap: 50px; }
    @media (max-width: 991px) { .blog-detail-grid { grid-template-columns: 1fr; } }

    .blog-main { background: #fff; border-radius: 30px; padding: 50px; box-shadow: 0 10px 40px rgba(0,0,0,0.02); border: 1.5px solid #F5F5f7; }
    
    .blog-hero-img { width: 100%; height: 500px; border-radius: 24px; object-fit: cover; margin-bottom: 40px; box-shadow: 0 15px 40px rgba(0,0,0,0.1); }
    
    .blog-post-meta { display: flex; align-items: center; gap: 25px; margin-bottom: 25px; font-size: 14px; font-weight: 700; color: var(--muted); }
    .blog-post-meta span i { color: var(--primary); margin-right: 8px; }
    
    .blog-main h1 { font-size: 42px; font-weight: 900; letter-spacing: -1.5px; line-height: 1.2; margin-bottom: 30px; color: var(--text); }
    
    .blog-content { font-size: 16px; line-height: 1.8; color: #444; font-weight: 500; }
    .blog-content h2, .blog-content h3 { font-weight: 800; color: #000; margin-top: 40px; margin-bottom: 20px; letter-spacing: -0.5px; }
    .blog-content p { margin-bottom: 25px; }
    .blog-content img { max-width: 100%; border-radius: 16px; margin: 30px 0; }
    
    /* Sidebar Luxury */
    .blog-side-card { background: #fff; border-radius: 26px; padding: 30px; border: 1.5px solid #F5F5f7; margin-bottom: 30px; }
    .side-t { font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: var(--muted); margin-bottom: 25px; border-bottom: 2px solid var(--primary); display: inline-block; padding-bottom: 5px; }
    
    .recent-post-item { display: flex; gap: 15px; margin-bottom: 20px; align-items: center; text-decoration: none; transition: 0.3s; }
    .recent-post-item:last-child { margin-bottom: 0; }
    .recent-post-item img { width: 70px; height: 70px; border-radius: 12px; object-fit: cover; flex-shrink: 0; }
    .recent-post-item div b { display: block; font-size: 13px; font-weight: 800; line-height: 1.3; color: var(--text); transition: 0.3s; }
    .recent-post-item:hover b { color: var(--primary); }
    .recent-post-item div span { font-size: 11px; color: var(--muted); font-weight: 600; margin-top: 4px; display: block; }

    .tag-cloud { display: flex; flex-wrap: wrap; gap: 10px; }
    .tag-item { background: #F5F5f7; color: #666; padding: 8px 16px; border-radius: 10px; font-size: 12px; font-weight: 800; text-decoration: none; transition: 0.3s; }
    .tag-item:hover { background: var(--primary); color: #fff; box-shadow: 0 8px 15px rgba(0,102,255,0.2); }
    
    .share-box { display: flex; gap: 12px; margin-top: 50px; padding-top: 30px; border-top: 1px dashed #E5E5EA; align-items: center; }
    .share-box b { font-size: 13px; font-weight: 800; text-transform: uppercase; margin-right: 10px; color: var(--muted); }
</style>
@endsection

@section('content')
<div class="container">
    <div class="site-breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('blog.index') }}">Tin tức</a>
        <i class="fas fa-chevron-right"></i>
        <span class="active">{{ $blog->title }}</span>
    </div>

    <div class="blog-detail-grid">
        <!-- Main Post -->
        <main class="blog-main" data-aos="fade-up">
            <div class="blog-post-meta">
                <span><i class="fas fa-tags"></i> CÔNG NGHỆ</span>
                <span><i class="far fa-calendar-alt"></i> {{ $blog->created_at->format('d/m/Y') }}</span>
                <span><i class="far fa-user"></i> {{ $blog->author->name ?? 'ADMIN' }}</span>
            </div>
            
            <h1>{{ $blog->title }}</h1>
            
            <img src="{{ Str::startsWith($blog->thumbnail, 'http') ? $blog->thumbnail : asset('storage/' . $blog->thumbnail) }}" class="blog-hero-img" alt="{{ $blog->title }}">
            
            <div class="blog-content">
                {!! $blog->content !!}
            </div>
            
            <div class="share-box">
                <b>CHIA SẺ BÀI VIẾT:</b>
                <a href="#" class="btn btn-primary btn-sm rounded-circle"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="btn btn-info btn-sm rounded-circle text-white"><i class="fab fa-twitter"></i></a>
                <a href="#" class="btn btn-success btn-sm rounded-circle"><i class="fab fa-whatsapp"></i></a>
            </div>
        </main>

        <!-- Sidebar -->
        <aside class="blog-sidebar">
            <div class="blog-side-card" data-aos="fade-left">
                <span class="side-t">BÀI VIẾT MỚI NHẤT</span>
                <div class="recent-posts">
                    @foreach($recentBlogs as $rb)
                    <a href="{{ route('blog.show', $rb->slug) }}" class="recent-post-item">
                        <img src="{{ Str::startsWith($rb->thumbnail, 'http') ? $rb->thumbnail : asset('storage/' . $rb->thumbnail) }}" alt="{{ $rb->title }}">
                        <div>
                            <b>{{ Str::limit($rb->title, 45) }}</b>
                            <span>{{ $rb->created_at->format('d M, Y') }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="blog-side-card" data-aos="fade-left" data-aos-delay="100">
                <span class="side-t">CÓ THỂ BẠN QUAN TÂM</span>
                <div class="tag-cloud">
                    <a href="#" class="tag-item">Review Laptop</a>
                    <a href="#" class="tag-item">PC Gaming</a>
                    <a href="#" class="tag-item">VGA Series</a>
                    <a href="#" class="tag-item">Công nghệ 2024</a>
                    <a href="#" class="tag-item">Setup Góc Máy</a>
                    <a href="#" class="tag-item">Ưu đãi độc quyền</a>
                </div>
            </div>
            
            <div class="blog-side-card bg-primary text-white border-0" data-aos="fade-left" data-aos-delay="200" style="background: linear-gradient(135deg, var(--primary), #0030a0) !important;">
                <h5 class="fw-900 mb-3 fs-5">ĐĂNG KÝ BẢN TIN</h5>
                <p class="small opacity-75 mb-4">Nhận trọn bộ tin tức công nghệ và mã giảm giá VIP sớm nhất qua Email của bạn.</p>
                <div class="input-group">
                    <input type="text" class="form-control border-0 shadow-none ps-3" placeholder="Email của bạn..." style="border-radius: 12px 0 0 12px;">
                    <button class="btn btn-dark border-0" style="border-radius: 0 12px 12px 0;"><i class="fas fa-paper-plane"></i></button>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>
@endsection
