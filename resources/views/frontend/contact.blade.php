@extends('frontend.layouts.app')

@section('title', 'Liên hệ ')

@section('styles')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        .cont-grid {
            display: grid;
            grid-template-columns: 1fr 450px;
            gap: 40px;
            margin-top: 30px;
        }

        @media (max-width: 991px) {
            .cont-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Premium Header inspired by Coupon/Blog */
        .cup-header {
            position: relative;
            background: url('{{ asset("frontend_assets/images/contact_bg.png") }}') no-repeat center center;
            background-size: cover;
            border-radius: 30px;
            padding: 80px 40px;
            text-align: center;
            margin-bottom: 40px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .cup-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.6) 100%);
            backdrop-filter: blur(4px);
            z-index: 1;
        }

        .cup-header h1 {
            position: relative;
            z-index: 2;
            font-size: 48px;
            font-weight: 950;
            letter-spacing: -2px;
            margin-bottom: 15px;
            color: #fff;
            text-transform: uppercase;
            text-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }

        .cup-header p {
            position: relative;
            z-index: 2;
            font-size: 15px;
            color: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
            font-weight: 600;
        }

        .cont-card {
            background: #fff;
            border-radius: 24px;
            padding: 40px;
            border: 1px solid #eee;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .sec-t {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .sec-t i {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(0, 65, 208, 0.08);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .sec-t h3 {
            font-size: 22px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.5px;
        }

        /* Modern Inputs */
        .form-l-group {
            margin-bottom: 20px;
        }

        .form-l-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #666;
            margin-bottom: 8px;
        }

        .form-lux {
            background: #f8fafc;
            border: 1.5px solid transparent;
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 14px;
            font-weight: 600;
            width: 100%;
            outline: none;
            transition: 0.3s;
        }

        .form-lux:focus {
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 65, 208, 0.08);
        }

        .btn-lux-send {
            height: 60px;
            width: 100%;
            border-radius: 18px;
            background: var(--primary);
            color: #fff;
            border: none;
            font-weight: 900;
            font-size: 16px;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 25px rgba(0, 65, 208, 0.15);
            transition: 0.4s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 10px;
        }

        .btn-lux-send:hover {
            transform: translateY(-4px);
            background: #000;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        }

        /* Info Cards */
        .i-card {
            background: #fff;
            border-radius: 20px;
            padding: 22px;
            display: flex;
            gap: 18px;
            align-items: center;
            border: 1px solid #eee;
            transition: 0.3s;
            margin-bottom: 18px;
        }

        .i-card:hover {
            border-color: var(--primary);
            transform: translateX(8px);
            background: #fdfdfd;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .i-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: #f8fafc;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: 0.3s;
            flex-shrink: 0;
        }

        .i-card:hover .i-icon {
            background: var(--primary);
            color: #fff;
            transform: scale(1.1);
        }

        .i-body b {
            font-size: 12px;
            font-weight: 800;
            display: block;
            margin-bottom: 2px;
            text-transform: uppercase;
            color: #888;
            letter-spacing: 0.5px;
        }

        .i-body span {
            font-size: 15px;
            font-weight: 700;
            color: #111;
            line-height: 1.4;
        }

        .map-box {
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid #eee;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
            height: 320px;
            margin-top: 25px;
        }
    </style>
@endsection

@section('content')
    <div class="container pb-6">
        <div class="site-breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <i class="fas fa-chevron-right"></i>
            <span class="active">Liên hệ</span>
        </div>

        <div class="cup-header aos-init aos-animate" data-aos="zoom-out">
            <h1 data-aos="fade-up">KẾT NỐI VỚI CHÚNG TÔI</h1>
            <p data-aos="fade-up" data-aos-delay="100">Đội ngũ luôn sẵn sàng lắng nghe và hỗ trợ bạn 24/7. Hãy để lại thông
                tin, chúng tôi sẽ phản hồi trong thời gian sớm nhất.</p>
        </div>

        <div class="cont-grid">
            <!-- Form -->
            <div data-aos="fade-right">
                <div class="sec-t">
                    <i class="fas fa-paper-plane"></i>
                    <h3 class="fw-900">GỬI TIN NHẮN</h3>
                </div>

                <div class="cont-card">
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4"
                            style="border-radius: 14px; background: #e6fffa; color: #2c7a7b;">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4"
                            style="border-radius: 14px; background: #fff5f5; color: #c53030;">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-l-group">
                                    <label class="form-l-label">Họ và tên</label>
                                    <input type="text" name="name" class="form-lux" placeholder="Nguyễn Văn A"
                                        value="{{ auth()->check() ? auth()->user()->name : old('name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-l-group">
                                    <label class="form-l-label">Số điện thoại</label>
                                    <input type="text" name="phone" class="form-lux" placeholder="090 000 000"
                                        value="{{ auth()->check() ? auth()->user()->phone : old('phone') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-l-group">
                            <label class="form-l-label">Địa chỉ Email</label>
                            <input type="email" name="email" class="form-lux" placeholder="ten-cua-ban@gmail.com"
                                value="{{ auth()->check() ? auth()->user()->email : old('email') }}" required>
                        </div>
                        <div class="form-l-group">
                            <label class="form-l-label">Chủ đề cần hỗ trợ</label>
                            <select name="subject" class="form-lux">
                                <option value="Tư vấn mua hàng" @selected(old('subject') == 'Tư vấn mua hàng')>Tư vấn mua hàng
                                </option>
                                <option value="Hỗ trợ kỹ thuật" @selected(old('subject') == 'Hỗ trợ kỹ thuật')>Hỗ trợ kỹ thuật
                                </option>
                                <option value="Khiếu nại / Phản hồi" @selected(old('subject') == 'Khiếu nại / Phản hồi')>Khiếu
                                    nại / Phản hồi</option>
                                <option value="Hợp tác kinh doanh" @selected(old('subject') == 'Hợp tác kinh doanh')>Hợp tác
                                    kinh doanh</option>
                                <option value="Khác" @selected(old('subject') == 'Khác')>Khác</option>
                            </select>
                        </div>
                        <div class="form-l-group">
                            <label class="form-l-label">Nội dung chi tiết</label>
                            <textarea name="message" class="form-lux" rows="6"
                                placeholder="Bạn cần chúng tôi giúp gì?"></textarea>
                        </div>
                        <button class="btn-lux-send">
                            GỬI TIN NHẮN NGAY <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info Side -->
            <div data-aos="fade-left">
                <h3 class="fw-900 ls-1 mb-5 opacity-40">THÔNG TIN CỬA HÀNG</h3>

                <div class="i-card shadow-sm">
                    <div class="i-icon"><i class="fas fa-location-dot"></i></div>
                    <div class="i-body">
                        <b>ĐỊA CHỈ TRỤ SỞ</b>
                        <span>{{ $siteSettings['address'] ?? '123 Đường Thủ Khoa Huân, Quận 1, TP. HCM' }}</span>
                    </div>
                </div>

                <div class="i-card shadow-sm">
                    <div class="i-icon"><i class="fas fa-phone-volume"></i></div>
                    <div class="i-body">
                        <b>HOTLINE TƯ VẤN</b>
                        <span>{{ $siteSettings['phone'] ?? '1900 1234' }} </span>
                    </div>
                </div>

                <div class="i-card shadow-sm">
                    <div class="i-icon"><i class="fas fa-envelope-open-text"></i></div>
                    <div class="i-body">
                        <b>EMAIL HỖ TRỢ</b>
                        <span>{{ $siteSettings['email'] ?? 'support@modernshop.com' }}</span>
                    </div>
                </div>

                <div class="i-card shadow-sm">
                    <div class="i-icon"><i class="fas fa-clock"></i></div>
                    <div class="i-body">
                        <b>GIỜ LÀM VIỆC</b>
                        <span>Thứ 2 - Chủ Nhật: 08:30 - 22:00</span>
                    </div>
                </div>

                <div class="map-box" data-aos="zoom-in">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.46023242835!2d106.69269!3d10.772347!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f3f1e94119d%3A0x6bfa097a1f59e9a4!2zQsObiBUaMOgbmgsIFF14bqtbiAx!5e0!3m2!1svi!2s!4v1710892400000!5m2!1svi!2s"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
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