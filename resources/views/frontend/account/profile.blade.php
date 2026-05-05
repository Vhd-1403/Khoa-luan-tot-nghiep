@extends('frontend.layouts.app')

@section('title', 'Thông tin cá nhân')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .acc-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #86868b;
            margin-bottom: 28px;
        }

        .acc-breadcrumb a {
            color: inherit;
            text-decoration: none;
        }

        .acc-breadcrumb a:hover {
            color: #0041d0;
        }

        .acc-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
            align-items: start;
        }

        @media(max-width:991px) {
            .acc-grid {
                grid-template-columns: 1fr;
            }
        }

        .acc-card {
            background: #fff;
            border-radius: 22px;
            border: 1px solid rgba(0, 0, 0, .07);
            padding: 32px;
            margin-bottom: 22px;
        }

        .acc-card-title {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: -.3px;
            color: #111;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .acc-card-title::before {
            content: '';
            width: 4px;
            height: 20px;
            background: #0041d0;
            border-radius: 10px;
        }

        /* Flash */
        .acc-flash {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .acc-flash-ok {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .acc-flash-err {
            background: #fff1f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* Avatar */
        .prof-avatar-wrap {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 24px;
            background: #f8fafc;
            border-radius: 18px;
            border: 1.5px dashed #e5e7eb;
            margin-bottom: 28px;
        }

        .prof-avatar-img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .1);
        }

        .prof-avatar-btn {
            font-size: 14px;
            font-weight: 700;
            color: #0041d0;
            cursor: pointer;
        }

        .prof-avatar-hint {
            font-size: 12px;
            color: #86868b;
            margin-top: 5px;
        }

        /* Form */
        .pf-group {
            margin-bottom: 22px;
        }

        .pf-label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #555;
            margin-bottom: 8px;
        }

        .pf-input {
            width: 100%;
            padding: 14px 18px;
            border: 1.5px solid #e5e7eb;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            color: #111;
            background: #f9fafb;
            outline: none;
            transition: .25s;
            font-family: inherit;
        }

        .pf-input:focus {
            border-color: #0041d0;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(0, 65, 208, .07);
        }

        .pf-input:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .pf-error {
            font-size: 13px;
            color: #ef4444;
            font-weight: 600;
            margin-top: 5px;
        }

        .pf-btn {
            padding: 15px 36px;
            border-radius: 16px;
            border: none;
            background: linear-gradient(135deg, #0041d0, #0066ff);
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: .3s;
            font-family: inherit;
        }

        .pf-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(0, 65, 208, .25);
        }

        /* Section divider */
        .pf-section-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #ccc;
            font-size: 12px;
            font-weight: 700;
            margin: 28px 0;
        }

        .pf-section-divider::before,
        .pf-section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f1f5f9;
        }
    </style>
@endsection

@section('content')
    <div class="container ">
        <div class="site-breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('account.dashboard') }}">Tài khoản</a>
            <i class="fas fa-chevron-right"></i>
            <span class="active">Hồ sơ cá nhân</span>
        </div>

        <div class="acc-grid">
            <aside>@include('frontend.account.sidebar')</aside>

            <main>
                @if(session('success'))
                    <div class="acc-flash acc-flash-ok"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="acc-flash acc-flash-err"><i class="bi bi-x-circle-fill"></i> {{ session('error') }}</div>
                @endif

                {{-- Profile Info --}}
                <div class="acc-card">
                    <div class="acc-card-title">Cập nhật thông tin</div>

                    <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')

                        {{-- Avatar --}}
                        <div class="prof-avatar-wrap">
                            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=0041d0&color=fff&bold=true&size=200' }}"
                                class="prof-avatar-img" id="avPreview">
                            <div>
                                <label for="avatarInput" class="prof-avatar-btn">
                                    <i class="bi bi-camera-fill me-1"></i> Đổi ảnh đại diện
                                </label>
                                <input type="file" name="avatar" id="avatarInput" accept="image/*" hidden
                                    onchange="previewImg(this)">
                                <div class="prof-avatar-hint">Hỗ trợ JPG, PNG. Tối đa 2MB.</div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="pf-group">
                                    <label class="pf-label" for="name">Họ và tên</label>
                                    <input type="text" id="name" name="name"
                                        class="pf-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                        value="{{ old('name', $user->name) }}" required>
                                    @error('name')<div class="pf-error">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="pf-group">
                                    <label class="pf-label" for="phone">Số điện thoại</label>
                                    <input type="text" id="phone" name="phone" class="pf-input"
                                        value="{{ old('phone', $user->phone) }}" placeholder="090 123 4567">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="pf-group">
                                    <label class="pf-label" for="email_ro">Email <span
                                            style="font-weight:500;opacity:.5;">(không thể thay đổi)</span></label>
                                    <input type="email" id="email_ro" class="pf-input" value="{{ $user->email }}" disabled>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="pf-btn">
                            <i class="bi bi-check-circle me-2"></i>Lưu thay đổi
                        </button>
                    </form>

                    <div class="pf-section-divider">ĐỔI MẬT KHẨU</div>

                    <form action="{{ route('account.password.update') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="pf-group">
                                    <label class="pf-label">Mật khẩu hiện tại</label>
                                    <input type="password" name="current_password"
                                        class="pf-input {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                                        required>
                                    @error('current_password')<div class="pf-error">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="pf-group">
                                    <label class="pf-label">Mật khẩu mới</label>
                                    <input type="password" name="password" class="pf-input" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="pf-group">
                                    <label class="pf-label">Xác nhận mật khẩu</label>
                                    <input type="password" name="password_confirmation" class="pf-input" required>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="pf-btn" style="background:linear-gradient(135deg,#374151,#111);">
                            <i class="bi bi-shield-lock me-2"></i>Cập nhật mật khẩu
                        </button>
                    </form>
                </div>
            </main>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function previewImg(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => document.getElementById('avPreview').src = e.target.result;
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection