@extends('frontend.layouts.auth')

@section('title', 'Đăng nhập')

@section('styles')
    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top left, #001a4d 0%, #0041d0 50%, #001a4d 100%);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .auth-container {
            width: 100%;
            max-width: 1000px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            z-index: 10;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Left Side: Info */
        .auth-info {
            background: linear-gradient(135deg, rgba(0, 65, 208, 0.05), rgba(0, 65, 208, 0.1));
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
        }

        .info-brand {
            margin-bottom: 40px;
        }

        .info-brand i {
            font-size: 48px;
            color: #0041d0;
            margin-bottom: 15px;
            display: block;
        }

        .info-brand h2 {
            font-size: 32px;
            font-weight: 900;
            color: #111;
            letter-spacing: -1px;
        }

        .info-brand p {
            font-size: 16px;
            color: #555;
            margin-top: 10px;
            line-height: 1.6;
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 25px;
        }

        .benefit-icon {
            width: 44px;
            height: 44px;
            background: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0041d0;
            font-size: 20px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
        }

        .benefit-text h4 {
            font-size: 16px;
            font-weight: 800;
            color: #111;
            margin: 0 0 4px;
        }

        .benefit-text p {
            font-size: 14px;
            color: #666;
            margin: 0;
            line-height: 1.4;
        }

        /* Right Side: Form */
        .auth-form-side {
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 35px;
            text-align: center;
        }

        .form-header h3 {
            font-size: 24px;
            font-weight: 800;
            color: #111;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #888;
            font-size: 14px;
            font-weight: 500;
        }

        /* Inputs */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            margin-left: 2px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 18px;
        }

        .form-input {
            width: 100%;
            height: 52px;
            padding: 0 20px 0 48px;
            border-radius: 14px;
            border: 2px solid #f1f5f9;
            background: #fff;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            outline: none;
        }

        .form-input:focus {
            border-color: #0041d0;
            box-shadow: 0 0 0 4px rgba(0, 65, 208, 0.08);
        }

        .eye-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #aaa;
        }

        .submit-btn {
            width: 100%;
            height: 56px;
            background: #0041d0;
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .submit-btn:hover {
            background: #0036ad;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 65, 208, 0.2);
        }

        /* Back Home Button */
        .back-home {
            position: absolute;
            top: 30px;
            left: 30px;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 20px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: 0.3s;
        }

        .back-home:hover {
            background: #fff;
            color: #0041d0;
            border-color: #fff;
        }

        @media (max-width: 991px) {
            .auth-container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }

            .auth-info {
                display: none;
            }

            .auth-form-side {
                padding: 40px 30px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="auth-page">
        <a href="{{ route('home') }}" class="back-home">
            <i class="bi bi-arrow-left"></i> Quay lại trang chủ
        </a>

        <div class="auth-container">
            <!-- Left Side -->
            <div class="auth-info">
                <div class="info-brand">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <h2>{{ $siteSettings['site_name'] ?? '' }}</h2>
                    <p>Nâng tầm trải nghiệm công nghệ của bạn với những linh kiện và giải pháp hàng đầu.</p>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon"><i class="bi bi-shield-check"></i></div>
                    <div class="benefit-text">
                        <h4>Sản phẩm chính hãng</h4>
                        <p>Cam kết 100% hàng chính hãng từ các thương hiệu lớn.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon"><i class="bi bi-truck"></i></div>
                    <div class="benefit-text">
                        <h4>Giao hàng siêu tốc</h4>
                        <p>Nhận hàng trong vòng 2h tại khu vực nội thành.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon"><i class="bi bi-headset"></i></div>
                    <div class="benefit-text">
                        <h4>Hỗ trợ 24/7</h4>
                        <p>Đội ngũ kỹ thuật chuyên nghiệp luôn sẵn sàng giúp đỡ.</p>
                    </div>
                </div>
            </div>

            <!-- Right Side -->
            <div class="auth-form-side">
                <div class="form-header">
                    <h3>Đăng nhập</h3>
                    <p>Chào mừng bạn quay trở lại</p>
                </div>

                @if(session('info'))
                    <div class="alert alert-info border-0 rounded-4 py-2 px-3 mb-4 small fw-bold">
                        <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-4 py-2 px-3 mb-4 small fw-bold">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-4 py-2 px-3 mb-4 small fw-bold">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('customer.login.post') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <div class="input-wrap">
                            <input type="email" name="email" class="form-input" value="{{ old('email') }}" required
                                placeholder="email@example.com">
                            <i class="bi bi-envelope"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mật khẩu</label>
                        <div class="input-wrap">
                            <input type="password" id="password" name="password" class="form-input" required
                                placeholder="••••••••">
                            <i class="bi bi-lock"></i>
                            <button type="button" class="eye-btn" onclick="togglePassword('password', this)"><i
                                    class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <label class="d-flex align-items-center gap-2 small fw-bold text-muted cursor-pointer">
                            <input type="checkbox" name="remember"> Ghi nhớ
                        </label>
                        <a href="#" class="small fw-bold text-primary text-decoration-none">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" class="submit-btn">ĐĂNG NHẬP</button>
                </form>

                <div class="text-center mt-5">
                    <p class="small fw-bold text-muted">Chưa có tài khoản? <a href="{{ route('customer.register') }}"
                            class="text-primary text-decoration-none">Đăng ký ngay</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
    </script>
@endsection