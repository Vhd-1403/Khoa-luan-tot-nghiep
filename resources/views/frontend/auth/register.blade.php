@extends('frontend.layouts.auth')

@section('title', 'Đăng ký')

@section('styles')
    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top right, #001a4d 0%, #0041d0 50%, #001a4d 100%);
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
            grid-template-columns: 0.9fr 1.1fr;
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

        /* Right Side: Info */
        .auth-info {
            background: linear-gradient(135deg, rgba(0, 65, 208, 0.05), rgba(0, 65, 208, 0.1));
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-left: 1px solid rgba(0, 0, 0, 0.05);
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

        /* Left Side: Form */
        .auth-form-side {
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 30px;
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

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 576px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Inputs */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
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
            height: 50px;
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
            <!-- Left Side: Form -->
            <div class="auth-form-side">
                <div class="form-header">
                    <h3>Tham gia ngay</h3>
                    <p>Tạo tài khoản để nhận nhiều ưu đãi</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-4 py-2 px-3 mb-4 small fw-bold">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('customer.register.post') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Họ và tên</label>
                        <div class="input-wrap">
                            <input type="text" name="name" class="form-input" value="{{ old('name') }}" required
                                placeholder="Nguyễn Văn A">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <div class="input-wrap">
                                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required
                                    placeholder="email@example.com">
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <div class="input-wrap">
                                <input type="text" name="phone" class="form-input" value="{{ old('phone') }}"
                                    placeholder="090 123 4567">
                                <i class="bi bi-telephone"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid">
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
                        <div class="form-group">
                            <label class="form-label">Xác nhận</label>
                            <div class="input-wrap">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-input" required placeholder="••••••••">
                                <i class="bi bi-lock-fill"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="d-flex align-items-center gap-2 small fw-bold text-muted cursor-pointer">
                            <input type="checkbox" required checked> Tôi đồng ý với Điều khoản sử dụng
                        </label>
                    </div>

                    <button type="submit" class="submit-btn">ĐĂNG KÝ NGAY</button>
                </form>

                <div class="text-center mt-5">
                    <p class="small fw-bold text-muted">Đã có tài khoản? <a href="{{ route('customer.login') }}"
                            class="text-primary text-decoration-none">Đăng nhập ngay</a></p>
                </div>
            </div>

            <!-- Right Side: Info -->
            <div class="auth-info">
                <div class="info-brand">
                    <i class="bi bi-rocket-takeoff-fill"></i>
                    <h2>Cộng đồng công nghệ</h2>
                    <p>Khám phá thế giới linh kiện chất lượng cao và cùng xây dựng những siêu máy tính mạnh mẽ nhất.</p>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon"><i class="bi bi-percent"></i></div>
                    <div class="benefit-text">
                        <h4>Ưu đãi độc quyền</h4>
                        <p>Nhận ngay mã giảm giá đặc biệt khi đăng ký thành viên mới.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon"><i class="bi bi-lightning"></i></div>
                    <div class="benefit-text">
                        <h4>Tích lũy điểm thưởng</h4>
                        <p>Mỗi đơn hàng đều tích điểm để đổi quà hấp dẫn.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon"><i class="bi bi-stars"></i></div>
                    <div class="benefit-text">
                        <h4>Đặc quyền VIP</h4>
                        <p>Trải nghiệm dịch vụ chăm sóc khách hàng ưu tiên.</p>
                    </div>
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