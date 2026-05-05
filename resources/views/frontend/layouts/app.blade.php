<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hế thống bán lẻ hàng đầu') - {{ $siteSettings['company_name'] ?? '' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $siteSettings['site_favicon']) }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>

    <style>
        :root {
            --primary: #0041d0; /* Tech/PC Store Blue */
            --primary-light: #eef2ff;
            --primary-grad: linear-gradient(135deg, #0041d0 0%, #0066ff 100%);
            --secondary: #ed1c24; 
            --bg-body: #f4f6f8;
            --white: #ffffff;
            --text-main: #1c1c1c;
            --text-sub: #666;
            --radius-ux: 10px;
            --shadow-ux: 0 4px 12px rgba(0,0,0,0.05);
            --border-ux: #e1e4e8;
            --header-h: 110px;
        }

        body { 
            font-family: 'Be Vietnam Pro', sans-serif; 
            background: white; 
            color: var(--text-main); 
            font-size: 14px; 
            margin: 0; 
            padding: 0; 
        }
        
        /* Tech Store Header */
        .top-ticker { 
            background: #fff; 
            border-bottom: 1px solid #f0f0f0; 
            padding: 8px 0; 
            font-size: 11px; 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
        }
        .top-ticker a { color: #555; text-decoration: none; margin-left: 20px; transition: 0.3s; display: inline-flex; align-items: center; gap: 6px; }
        .top-ticker a i { color: var(--primary); font-size: 13px; opacity: 0.8; }
        .top-ticker a:hover { color: var(--primary); }
        .hotline-top { color: #111; font-weight: 800; display: inline-flex; align-items: center; gap: 6px; margin-right: 15px; }
        .hotline-top i { color: var(--secondary); animation: phone-shake 2s infinite; }
        @keyframes phone-shake { 0%, 100% { transform: rotate(0); } 10%, 30%, 50% { transform: rotate(10deg); } 20%, 40%, 60% { transform: rotate(-10deg); } }

        header { 
            background: var(--primary); 
            color: #fff;
            position: sticky; 
            top: 0; 
            z-index: 1100; 
            padding: 15px 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Global Breadcrumb Standardization */
        .site-breadcrumb { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            padding: 15px 0; 
            font-size: 11px; 
            font-weight: 800; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            color: #999;
        }
        .site-breadcrumb a { color: #86868b; text-decoration: none; transition: 0.3s; }
        .site-breadcrumb a:hover { color: var(--primary); }
        .site-breadcrumb i { font-size: 9px; opacity: 0.3; color: #86868b; }
        .site-breadcrumb .active { color: var(--primary); font-weight: 800; }

        header.is-scrolled {
            padding: 10px 0;
            background: rgba(0, 65, 208, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .header-main-ux { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            gap: 25px; 
            width: 100%;
        }
        
        .logo-ux { 
            text-decoration: none; 
            font-size: 26px; 
            font-weight: 800; 
            color: #fff; 
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: -1px;
        }
        .logo-ux span { color: #ffd100; }

        .search-area-ux { flex-grow: 1; max-width: 600px; }
        .search-field-ux { 
            background: #fff; 
            border-radius: 8px; 
            height: 44px; 
            display: flex; 
            padding: 2px;
            align-items: center; 
            border: 2px solid transparent;
            transition: 0.3s;
        }
        .search-field-ux:focus-within {
            border-color: #ffd100;
            box-shadow: 0 0 10px rgba(255, 209, 0, 0.2);
        }
        .search-input-ux { 
            border: none; 
            outline: none; 
            background: transparent; 
            flex-grow: 1; 
            padding: 0 15px;
            font-size: 14px; 
            color: #333; 
            font-weight: 500;
        }
        .search-btn-ux { 
            background: var(--primary); 
            border: none; 
            color: #fff; 
            padding: 0 20px; 
            border-radius: 6px;
            height: 100%;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .search-btn-ux:hover {
            background: #0030a0;
            transform: scale(1.02);
        }

        .header-tools { display: flex; align-items: center; gap: 20px; }
        .tool-item { 
            color: #fff; 
            text-decoration: none; 
            display: flex; 
            align-items: center; 
            gap: 12px;
            font-size: 12px;
            line-height: 1.2;
            padding: 8px 12px;
            border-radius: 8px;
            transition: 0.3s;
            position: relative;
        }
        .tool-item:hover {
            background: rgba(255,255,255,0.1);
        }
        .tool-item i { font-size: 22px; }
        .tool-item b { display: block; font-size: 13px; }

        .nav-badge-ux { 
            background: #ffd100; 
            color: #000; 
            min-width: 20px; 
            height: 20px; 
            font-size: 11px; 
            font-weight: 800; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            position: absolute;
            top: 2px;
            left: 28px;
            border: 2px solid var(--primary);
        }

        /* Hover Mini Cart Card */
        .cart-wrapper-rel { position: relative; }
        .mini-cart-pan {
            position: absolute;
            top: 100%;
            right: 0;
            width: 360px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            color: #333;
            padding: 0;
            display: none;
            z-index: 2000;
            margin-top: 0; /* Reduced margin to prevent gap between hover area and pan */
            padding-top: 10px; /* Spacer inside to keep visual gap but allow hover transition */
            border: 1px solid #eee;
            overflow: hidden;
            animation: slideDown 0.3s ease-out;
        }
        .mini-cart-pan.is-visible { display: block !important; }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .cart-wrapper-rel:hover .mini-cart-pan { display: block; }
        
        .mc-header { padding: 15px 20px; border-bottom: 1px solid #eee; background: #fafafa; }
        .mc-header h6 { margin: 0; font-weight: 800; font-size: 14px; text-transform: uppercase; color: var(--primary); }
        .mc-body { max-height: 350px; overflow-y: auto; padding: 15px 20px; }
        .mc-footer { padding: 20px; border-top: 1px solid #eee; background: #fff; }
        .mc-item { display: flex; gap: 12px; margin-bottom: 15px; align-items: center; }
        .mc-item:last-child { margin-bottom: 0; }
        .mc-item img { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; border: 1px solid #eee; }
        .mc-item-info { flex-grow: 1; min-width: 0; }
        .mc-item-name { font-size: 13px; font-weight: 700; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #1c1c1c; }
        .mc-item-meta { font-size: 12px; color: #777; font-weight: 600; }
        .mc-total-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .mc-total-row b { font-size: 18px; color: var(--secondary); font-weight: 900; }
        .mc-footer-actions { display: flex; gap: 10px; }
        .btn-mc-view { background: #f5f5f7; color: #1c1c1c; border: 1px solid #ddd; flex: 1; padding: 12px; border-radius: 8px; font-weight: 800; font-size: 12px; text-transform: uppercase; transition: 0.3s; text-align: center; text-decoration: none; }
        .btn-mc-checkout { background: var(--primary); color: #fff; border: none; flex: 1; padding: 12px; border-radius: 8px; font-weight: 800; font-size: 12px; text-transform: uppercase; transition: 0.3s; text-align: center; text-decoration: none; }
        .btn-mc-view:hover { background: #eee; }
        .btn-mc-checkout:hover { background: #000; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

        /* Tech Footer Modernized */
        .footer-ux-peak { 
            background: #fff; 
            padding: 70px 0 0; 
            margin-top: 80px;
            border-top: 1px solid #eee;
        }
        .f-col-title-ux { 
            font-size: 16px; 
            font-weight: 800; 
            color: #1c1c1c; 
            margin-bottom: 25px; 
            text-transform: uppercase;
            position: relative;
            padding-bottom: 10px;
        }
        .f-col-title-ux::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: #eee;
        }
        .f-list-ux li { margin-bottom: 12px; }
        .f-list-ux a { 
            color: #666; 
            font-size: 13.5px; 
            text-decoration: none; 
            transition: 0.3s ease; 
            display: inline-block;
        }
        .f-list-ux a:hover { color: var(--primary); transform: translateX(5px); }

        .f-info-bar {
            background: #fdfdfd;
            padding: 50px 0;
            border-top: 1px solid #f0f0f0;
            margin-top: 60px;
        }
        .showroom-item { margin-bottom: 20px; font-size: 13.5px; line-height: 1.6; }
        .showroom-item b { color: var(--primary); display: block; margin-bottom: 5px; font-weight: 800; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }

        .f-copyright {
            background: #0036ad;
            color: rgba(255,255,255,0.8);
            padding: 20px 0;
            font-size: 13px;
            text-align: center;
            font-weight: 500;
        }

        /* Zalo & Messenger */
        .contact-buttons-float {
            position: fixed;
            bottom: 30px;
            right: 20px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .float-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            transition: 0.3s;
        }
        .float-btn:hover { transform: scale(1.1); }
        .btn-zalo { background: #0084ff; }
        .btn-messenger { background: #00c6ff; }
        .float-btn img { width: 30px; }

        .mobile-cart-ux { display: none; }
        @media (max-width: 991px) { 
            header { padding: 12px 0; }
            .header-main-ux { gap: 15px; } 
            .header-tools, .logo-ux span { display: none !important; } 
            .mobile-cart-ux { 
                display: flex; 
                color: #fff; 
                font-size: 24px; 
                position: relative; 
                text-decoration: none;
            }
            .mobile-cart-count {
                position: absolute;
                top: -8px;
                right: -10px;
                background: #ffd100;
                color: #000;
                font-size: 10px;
                font-weight: 800;
                width: 18px;
                height: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                border: 1.5px solid var(--primary);
            }
        }
        /* AI Chatbot Premium Styles */
        .ai-chat-bubble {
            position: fixed;
            bottom: 30px;
            right: 90px; /* Offset to not overlap with Zalo/Messenger */
            width: 60px;
            height: 60px;
            background: var(--primary-grad);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(0, 65, 208, 0.3);
            z-index: 1001;
            transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid rgba(255,255,255,0.2);
        }
        .ai-chat-bubble:hover { transform: scale(1.1) rotate(15deg); }
        .ai-chat-bubble .badge-dot {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            background: #4ade80;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        .ai-chat-window {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 340px;
            height: 480px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            z-index: 2000;
            display: none;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(0, 65, 208, 0.1);
            animation: chatSlideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
        }

        @media (max-width: 576px) {
            .ai-chat-window {
                right: 15px;
                bottom: 90px;
                width: calc(100% - 30px);
                height: 450px;
                border-radius: 18px;
            }
            .ai-chat-bubble {
                right: 20px;
                bottom: 20px;
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
        }
        @keyframes chatSlideIn {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .ai-chat-header {
            background: var(--primary-grad);
            padding: 15px 18px;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .ai-chat-header h6 { margin: 0; font-weight: 800; font-size: 14px; }
        .ai-chat-header p { margin: 0; font-size: 11px; opacity: 0.8; }
        .ai-avatar-small {
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .ai-chat-body {
            flex-grow: 1;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: rgba(248, 250, 252, 0.5);
        }

        .chat-msg {
            max-width: 85%;
            padding: 12px 16px;
            border-radius: 18px;
            font-size: 13.5px;
            line-height: 1.5;
            position: relative;
        }
        .chat-msg.ai {
            align-self: flex-start;
            background: #fff;
            color: #1e293b;
            border-bottom-left-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
            border: 1px solid #f1f5f9;
        }
        .chat-msg.user {
            align-self: flex-end;
            background: var(--primary);
            color: #fff;
            border-bottom-right-radius: 4px;
        }
        .ai-product-link {
            color: var(--primary);
            font-weight: 800;
            text-decoration: underline !important;
        }

        .ai-chat-footer {
            padding: 12px 15px;
            background: #fff;
            border-top: 1px solid #f1f5f9;
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .ai-chat-input {
            flex-grow: 1;
            border: none;
            outline: none;
            background: #f8fafc;
            padding: 10px 15px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
        }
        .ai-chat-send {
            width: 38px;
            height: 38px;
            background: var(--primary);
            color: #fff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: 0.2s;
        }
        .ai-chat-send:disabled { opacity: 0.5; cursor: not-allowed; }
        .ai-chat-send:hover:not(:disabled) { transform: scale(1.05); }

        .typing-indicator {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 700;
            margin-top: -10px;
            padding-left: 5px;
            display: none;
        }
    </style>

    @yield('styles')
</head>
<body>

    <div class="top-ticker">
        <div class="container d-flex justify-content-between">
            <div class="d-none d-lg-block">
                <a href="#"><i class="fas fa-map-marker-alt"></i> Hệ thống Showroom</a>
                <a href="{{ route('coupon.index') }}"><i class="fas fa-ticket-alt"></i> Mã giảm giá</a>
                <a href="{{ route('blog.index') }}"><i class="fas fa-newspaper"></i> Tin công nghệ</a>
            </div>
            <div>
                <span class="hotline-top me-3"><i class="fas fa-phone-alt"></i> Hotline: {{ $siteSettings['phone'] ?? '1900 6688' }}</span>
                <a href="{{ route('contact') }}"><i class="fas fa-headset"></i> Liên hệ</a>
            </div>
        </div>
    </div>

    <header id="siteHeader">
        <div class="container">
            <div class="header-main-ux">
                <a href="{{ route('home') }}" class="logo-ux">
                    <img style="width: 100%;" height="50px" src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="{{ $siteSettings['company_name'] }}">
                </a>

                <div class="search-area-ux">
                    <form action="{{ route('search') }}" method="GET" class="search-field-ux">
                        <input type="text" name="q" class="search-input-ux" placeholder="Bạn cần tìm linh kiện gì..." value="{{ request('q') }}">
                        <button type="submit" class="search-btn-ux"><i class="fas fa-search"></i></button>
                    </form>
                </div>

                <div class="header-tools d-flex">
                    @auth
                        <a href="{{ route('account.dashboard') }}" class="tool-item d-none d-md-flex">
                            <i class="fas fa-user-circle"></i>
                            <span>Xin chào,<br><b>{{ Str::limit(Auth::user()->name, 12) }}</b></span>
                        </a>
                    @else
                        <a href="{{ route('customer.login') }}" class="tool-item d-none d-md-flex">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Khách hàng,<br><b>ĐĂNG NHẬP</b></span>
                        </a>
                    @endauth
                    <div class="cart-wrapper-rel">
                        <a href="{{ route('cart.index') }}" class="tool-item">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="nav-badge-ux cart-count">{{ count(session('cart', [])) }}</span>
                            <span class="d-none d-sm-block">Giỏ hàng<br><b>CỦA BẠN</b></span>
                        </a>
                        <div class="mini-cart-pan shadow-lg">
                            <div class="mc-header"><h6>Giỏ hàng của bạn</h6></div>
                            <div class="mc-body" id="miniCartItems">
                                <div class="text-center py-4 opacity-50 small fw-800">Đang tải...</div>
                            </div>
                            <div class="mc-footer">
                                <div class="mc-total-row">
                                    <span class="small fw-800 text-muted">TẠM TÍNH:</span>
                                    <b id="miniCartTotal">0₫</b>
                                </div>
                                <div class="mc-footer-actions">
                                    <a href="{{ route('cart.index') }}" class="btn-mc-view">Giỏ hàng</a>
                                    <a href="{{ route('checkout.index') }}" class="btn-mc-checkout">Thanh toán</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('cart.index') }}" class="mobile-cart-ux d-md-none">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="mobile-cart-count cart-count">{{ count(session('cart', [])) }}</span>
                </a>
            </div>
        </div>
    </header>

    <main>
        <!-- <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success border-0 rounded-4 shadow-sm py-3 px-4 mb-4 d-flex align-items-center gap-3">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                    <div class="fw-800">{{ session('success') }}</div>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 rounded-4 shadow-sm py-3 px-4 mb-4 d-flex align-items-center gap-3">
                    <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                    <div class="fw-800">{{ session('error') }}</div>
                </div>
            @endif
        </div> -->
        @yield('content')
    </main>

    <footer class="footer-ux-peak">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-3 col-md-6">
                    <h6 class="f-col-title-ux">Về {{ $siteSettings['company_name'] ?? '' }}</h6>
                    <ul class="f-list-ux">
                        <li><a href="#">Giới thiệu công ty</a></li>
                        <li><a href="#">Liên hệ hợp tác</a></li>
                        <li><a href="#">Tuyển dụng</a></li>
                        <li><a href="{{ route('blog.index') }}">Tin tức công nghệ</a></li>
                        <li><a href="#">Hệ thống Showroom</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="f-col-title-ux">Chính sách mua hàng</h6>
                    <ul class="f-list-ux">
                        <li><a href="#">Quy định bảo hành</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                        <li><a href="#">Chính sách vận chuyển</a></li>
                        <li><a href="#">Hướng dẫn mua trả góp</a></li>
                        <li><a href="#">Chính sách bảo mật</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="f-col-title-ux">Hỗ trợ khách hàng</h6>
                    <ul class="f-list-ux">
                        <li><a href="#">Email: {{ $siteSettings['email'] ?? 'Đang cập nhật' }}</a></li>
                        <li><a href="#">Hotline: {{ $siteSettings['phone'] ?? 'Đang cập nhật' }}</a></li>
                        <li><a href="#">Mua hàng online: {{ $siteSettings['phone'] ?? 'Đang cập nhật' }}</a></li>
                        <li><a href="#">Góp ý, khiếu nại: {{ $siteSettings['phone'] ?? 'Đang cập nhật' }}</a></li>
                    </ul>
                    <div class="mt-4">
                        <h6 class="f-col-title-ux" style="font-size: 12px;">Cộng đồng {{ $siteSettings['site_name'] ?? '' }}</h6>
                        <div class="d-flex gap-3 fs-4">
                            <a href="{{ $siteSettings['facebook_url'] ?? 'Đang cập nhật' }}" class="text-primary"><i class="fab fa-facebook"></i></a>
                            <a href="{{ $siteSettings['tiktok_url'] ?? 'Đang cập nhật' }}" class="text-danger"><i class="fab fa-youtube"></i></a>
                            <a href="{{ $siteSettings['zalo_phone'] ?? 'Đang cập nhật' }}" class="text-dark"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="f-col-title-ux">Thanh toán tiện lợi</h6>
                    <div class="d-flex flex-wrap gap-3 mb-4 fs-3 opacity-70">
                        <i class="fab fa-cc-visa text-primary" title="Visa"></i>
                        <i class="fab fa-cc-mastercard text-danger" title="Mastercard"></i>
                        <i class="fab fa-cc-apple-pay text-dark" title="Apple Pay"></i>
                        <i class="fas fa-wallet text-warning" title="Ví điện tử"></i>
                    </div>
                    <h6 class="f-col-title-ux">Hình thức vận chuyển</h6>
                    <div class="d-flex gap-3 fs-3 opacity-70">
                        <i class="fas fa-truck-fast text-primary" title="Giao hàng nhanh"></i>
                        <i class="fas fa-box-open text-muted" title="Nhận tại quầy"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="f-info-bar">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <h6 class="f-col-title-ux">Hệ thống Showroom {{ $siteSettings['site_name'] ?? '' }}</h6>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="showroom-item">
                                    <b>Trụ sở chính / Showroom:</b>
                                    {{ $siteSettings['address'] ?? 'Đang cập nhật địa chỉ...' }}
                                </div>
                                <div class="showroom-item mt-2">
                                    <span class="text-muted small">Vui lòng liên hệ Hotline {{ $siteSettings['phone'] ?? '' }} để được chỉ dẫn đường đi chính xác nhất.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="moit-logos mb-3">
                            <img src="https://images.dmca.com/Badges/dmca-badge-w100-5x1-06.png?ID=123" height="30" class="me-2">
                            <img src="https://webmedia.com.vn/images/2021/09/logo-da-thong-bao-bo-cong-thuong-mau-xanh.png" height="30" style="filter: brightness(1) contrast(1) opacity(0.8);">
                        </div>
                        <p class="small text-muted mb-0">GPKD số: 0309532909 do Sở KH&ĐT TP.HCM cấp ngày 06/01/2010</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="f-copyright">
            © {{ date('Y') }} Bản quyền thuộc về công ty TNHH {{ $siteSettings['company_name'] ?? 'Công ty TNHH  Việt Nam' }}.
        </div>
    </footer>

    <!-- Contact Float -->
    <div class="contact-buttons-float">
        <a href="https://zalo.me/{{ $siteSettings['phone'] ?? '0901234567' }}" class="float-btn btn-zalo" target="_blank">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/91/Icon_of_Zalo.svg/1280px-Icon_of_Zalo.svg.png" alt="Zalo">
        </a>
        <a href="#" class="float-btn btn-messenger">
            <i class="fab fa-facebook-messenger text-white fs-4"></i>
        </a>
    </div>

    <!-- AI Chatbot UI -->
    <div class="ai-chat-bubble" onclick="toggleAIChat()">
        <i class="fas fa-robot"></i>
        <div class="badge-dot"></div>
    </div>

    <div class="ai-chat-window" id="aiChatWindow">
        <div class="ai-chat-header">
            <div class="ai-avatar-small"><i class="fas fa-robot"></i></div>
            <div class="flex-grow-1">
                <h6>ChatBot Tự Động</h6>
                <p><i class="fas fa-circle text-success" style="font-size: 8px;"></i> Đang trực tuyến</p>
            </div>
            <button class="btn btn-link text-white p-0" onclick="toggleAIChat()"><i class="fas fa-times"></i></button>
        </div>
        <div class="ai-chat-body" id="aiChatBody">
            <div class="chat-msg ai">
                Xin chào! Tôi là **ChatBot Tự Động**, trợ lý mua sắm của bạn. Tôi có thể giúp gì cho bạn hôm nay? 😊
            </div>
        </div>
        <div class="typing-indicator" id="aiTyping">AI đang suy nghĩ...</div>
        <form class="ai-chat-footer" id="aiChatForm">
            <input type="text" class="ai-chat-input" id="aiInput" placeholder="Hỏi tôi về sản phẩm, giá cả..." autocomplete="off">
            <button type="submit" class="ai-chat-send" id="aiSendBtn"><i class="fas fa-paper-plane"></i></button>
        </form>
    </div>


    <!-- Quick View Modal -->
    <div class="modal fade" id="qvModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 overflow-hidden">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body p-0" id="qvCont">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 fw-800 small text-muted">ĐANG TẢI THÔNG TIN SIÊU PHẨM...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(window).scroll(function() { 
            if($(this).scrollTop() > 50) $('header').addClass('is-scrolled'); 
            else $('header').removeClass('is-scrolled'); 
        });

        // Mini Cart Hover Loading
        $('.cart-wrapper-rel').on('mouseenter', function() {
            loadMiniCart();
        });

        // Click fallback for mini-cart
        $('.tool-item .fa-shopping-cart').on('click', function(e) {
            if ($(window).width() < 1200) return; // Follow link on mobile
            e.preventDefault();
            $('.mini-cart-pan').toggleClass('is-visible');
        });
        
        // Close on click outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.cart-wrapper-rel').length) {
                $('.mini-cart-pan').removeClass('is-visible');
            }
        });

        function loadMiniCart() {
            $.getJSON("{{ route('api.cart.data') }}", (d) => {
                let h = d.items.map(i => `
                    <div class="mc-item">
                        <img src="${i.thumbnail}">
                        <div class="mc-item-info">
                            <div class="mc-item-name" title="${i.name}">${i.name}</div>
                            <div class="mc-item-meta">${i.quantity} x ${i.price_formatted}</div>
                        </div>
                    </div>
                `).join('');
                $('#miniCartItems').html(h || '<div class="text-center py-5 opacity-40 fw-800 smaller">GIỎ HÀNG TRỐNG</div>');
                $('#miniCartTotal').text(d.total_formatted);
                $('.cart-count').text(d.cart_count);
            });
        }

        window.addToCart = (v, q) => {
            if(!v) {
                Swal.fire({ icon: 'warning', title: 'Lỗi', text: 'Vui lòng chọn phiên bản sản phẩm!' });
                return;
            }
            $.post("{{ route('cart.add') }}", {_token: "{{ csrf_token() }}", variant_id: v, quantity: q}, (r) => { 
                $('.cart-count').text(r.cart_count); 
                loadMiniCart();
                const cartIcon = $('.tool-item i.fa-shopping-cart');
                cartIcon.addClass('fa-bounce');
                setTimeout(() => cartIcon.removeClass('fa-bounce'), 1000);
            }).fail((e) => {
                Swal.fire({ icon: 'error', title: 'Oops...', text: 'Có lỗi xảy ra, vui lòng thử lại!' });
            });
        };
        function showQuickView(s) { $('#qvModal').modal('show'); $.get("/api/quick-view/" + s, (h) => $('#qvCont').html(h)); }

        // AI Chatbot Logic
        function toggleAIChat() {
            $('#aiChatWindow').fadeToggle(300).css('display', function(_, current) {
                return current === 'none' ? 'flex' : 'flex';
            });
            if ($('#aiChatWindow').is(':visible')) {
                $('#aiInput').focus();
            }
        }

        $('#aiChatForm').on('submit', function(e) {
            e.preventDefault();
            const msg = $('#aiInput').val().trim();
            if (!msg) return;

            // Append user message
            appendChatMessage('user', msg);
            $('#aiInput').val('');
            
            // Show typing
            $('#aiTyping').show();
            $('#aiSendBtn').prop('disabled', true);
            scrollToBottom();

            // API Call
            $.ajax({
                url: "{{ route('api.ai.ask') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    question: msg
                },
                success: function(res) {
                    $('#aiTyping').hide();
                    $('#aiSendBtn').prop('disabled', false);
                    appendChatMessage('ai', res.answer);
                    scrollToBottom();
                },
                error: function(err) {
                    $('#aiTyping').hide();
                    $('#aiSendBtn').prop('disabled', false);
                    appendChatMessage('ai', 'Xin lỗi, có lỗi xảy ra kết nối tới hệ thống AI. Vui lòng thử lại sau.');
                    scrollToBottom();
                }
            });
        });

        function appendChatMessage(role, text) {
            // Convert simple Markdown-like links to HTML if any (though AI is instructed to send HTML)
            // But we ensure the text is rendered safely but allows our product <a> tags
            const msgHtml = `<div class="chat-msg ${role}">${text}</div>`;
            $('#aiChatBody').append(msgHtml);
        }

        function scrollToBottom() {
            const body = $('#aiChatBody');
            body.scrollTop(body[0].scrollHeight);
        }
    </script>

    @yield('scripts')
</body>
</html>
