@extends('frontend.layouts.app')

@section('title', 'Tài khoản của tôi')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* ─── Breadcrumb standardized ─── */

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

        /* Card base */
        .acc-card {
            background: #fff;
            border-radius: 22px;
            border: 1px solid rgba(0, 0, 0, .07);
            padding: 28px;
            margin-bottom: 22px;
        }

        .acc-card-head {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #86868b;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .acc-card-head a {
            font-size: 13px;
            font-weight: 700;
            color: #0041d0;
            text-decoration: none;
        }

        .acc-card-head a:hover {
            text-decoration: underline;
        }

        /* Welcome banner */
        .acc-welcome {
            background: linear-gradient(135deg, #0041d0, #0066ff 60%, #3399ff);
            color: #fff;
            border-radius: 22px;
            padding: 32px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            overflow: hidden;
            position: relative;
        }

        .acc-welcome::after {
            content: '\F1DA';
            font-family: 'Bootstrap-icons';
            position: absolute;
            right: 28px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 90px;
            opacity: .08;
            color: #fff;
        }

        .acc-welcome h2 {
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -.5px;
            margin-bottom: 6px;
        }

        .acc-welcome p {
            font-size: 14px;
            opacity: .8;
            margin: 0;
        }

        /* Stats */
        .acc-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        @media(max-width:576px) {
            .acc-stats {
                grid-template-columns: 1fr 1fr;
            }
        }

        .acc-stat {
            background: #fff;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, .07);
            padding: 22px 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: .25s;
        }

        .acc-stat:hover {
            border-color: #0041d0;
            transform: translateY(-3px);
        }

        .acc-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #0041d0;
        }

        .acc-stat-val {
            font-size: 26px;
            font-weight: 900;
            color: #111;
            line-height: 1;
        }

        .acc-stat-lbl {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #86868b;
        }

        /* Orders table */
        .acc-orders-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .acc-orders-table thead th {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #86868b;
            padding: 0 16px 8px;
        }

        .acc-orders-table tbody tr {
            background: #fff;
            border: 1px solid #f1f5f9;
        }

        .acc-orders-table tbody td {
            padding: 16px;
            font-size: 14px;
            font-weight: 600;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }

        .acc-orders-table tbody td:first-child {
            border-left: 1px solid #f1f5f9;
            border-radius: 14px 0 0 14px;
        }

        .acc-orders-table tbody td:last-child {
            border-right: 1px solid #f1f5f9;
            border-radius: 0 14px 14px 0;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
        }

        .status-pending {
            background: #fef9c3;
            color: #a16207;
        }

        .status-processing {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-shipped {
            background: #e0f2fe;
            color: #0369a1;
        }

        .status-delivered {
            background: #dcfce7;
            color: #15803d;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* Info quick view */
        .acc-info-row {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .acc-info-item label {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #86868b;
            display: block;
            margin-bottom: 3px;
        }

        .acc-info-item span {
            font-size: 15px;
            font-weight: 700;
            color: #111;
        }

        /* Alert */
        .acc-flash {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .acc-flash-ok {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
    </style>
@endsection

@section('content')
    <div class="container ">
        <div class="site-breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <i class="fas fa-chevron-right"></i>
            <span class="active">Tài khoản của tôi</span>
        </div>

        <div class="acc-grid">
            {{-- Sidebar --}}
            <aside>
                @include('frontend.account.sidebar')
            </aside>

            {{-- Main --}}
            <main>
                @if(session('success'))
                    <div class="acc-flash acc-flash-ok"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
                @endif

                {{-- Welcome --}}
                <div class="acc-welcome">
                    <div>
                        <h2>Chào, {{ explode(' ', Auth::user()->name)[count(explode(' ', Auth::user()->name)) - 1] }}! 👋</h2>
                        <p>Chào mừng bạn quay trở lại. Hôm nay có gì mới không?</p>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="acc-stats">
                    <div class="acc-stat">
                        <div class="acc-stat-icon"><i class="bi bi-box-seam"></i></div>
                        <div class="acc-stat-val">{{ $totalOrdersCount }}</div>
                        <div class="acc-stat-lbl">Đơn hàng</div>
                    </div>
                    <div class="acc-stat">
                        <div class="acc-stat-icon" style="background:#fff7ed;color:#ea580c;"><i
                                class="bi bi-clock-history"></i></div>
                        <div class="acc-stat-val">{{ $pendingOrdersCount }}</div>
                        <div class="acc-stat-lbl">Chờ xử lý</div>
                    </div>
                    <div class="acc-stat">
                        <div class="acc-stat-icon" style="background:#f0fdf4;color:#16a34a;"><i class="bi bi-wallet2"></i>
                        </div>
                        <div class="acc-stat-val" style="font-size:18px;">{{ number_format($totalSpent, 0, ',', '.') }}₫
                        </div>
                        <div class="acc-stat-lbl">Đã chi tiêu</div>
                    </div>
                </div>

                {{-- Recent Orders --}}
                <div class="acc-card">
                    <div class="acc-card-head">
                        Đơn hàng gần đây
                        <a href="{{ route('account.orders') }}">Xem tất cả <i class="bi bi-arrow-right"></i></a>
                    </div>
                    @if(count($recentOrders) > 0)
                        <div class="table-responsive">
                            <table class="acc-orders-table">
                                <thead>
                                    <tr>
                                        <th>Mã đơn</th>
                                        <th>Ngày đặt</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td style="color:#0041d0;">#{{ $order->order_code }}</td>
                                            <td style="color:#86868b;">{{ $order->created_at->format('d/m/Y') }}</td>
                                            <td class="fw-bold">{{ number_format($order->final_amount, 0, ',', '.') }}₫</td>
                                            <td>
                                                @php $s = $order->status; @endphp
                                                <span class="status-badge status-{{ $s }}">
                                                    {{ ['pending' => 'Chờ xử lý', 'processing' => 'Đang chuẩn bị', 'shipped' => 'Đang giao', 'delivered' => 'Đã giao', 'cancelled' => 'Đã hủy'][$s] ?? $s }}
                                                </span>
                                            </td>
                                            <td><a href="{{ route('account.orders.show', $order->order_code) }}"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">Chi tiết</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-box-open" style="font-size:48px;opacity:.2;"></i>
                            <p class="text-muted mt-3 fw-bold">Bạn chưa có đơn hàng nào</p>
                            <a href="{{ route('products.all') }}" class="btn btn-primary rounded-pill px-4">Mua sắm ngay</a>
                        </div>
                    @endif
                </div>

                {{-- Quick Info + Support --}}
                <div class="row g-3">
                    <div class="col-md-7">
                        <div class="acc-card h-100 mb-0">
                            <div class="acc-card-head">Thông tin giao hàng <a href="{{ route('account.profile') }}">Chỉnh
                                    sửa</a></div>
                            <div class="acc-info-row">
                                <div class="acc-info-item">
                                    <label>Họ và tên</label>
                                    <span>{{ Auth::user()->name }}</span>
                                </div>
                                <div class="acc-info-item">
                                    <label>Email</label>
                                    <span>{{ Auth::user()->email }}</span>
                                </div>
                                <div class="acc-info-item">
                                    <label>Số điện thoại</label>
                                    <span>{{ Auth::user()->phone ?? '— Chưa cập nhật' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="acc-card h-100 mb-0 d-flex flex-column justify-content-center text-center">
                            <i class="bi bi-headset" style="font-size:40px;color:#0041d0;opacity:.4;"></i>
                            <h6 class="fw-bold mt-3 mb-2">Bạn cần hỗ trợ?</h6>
                            <p class="text-muted small mb-4">Chúng tôi sẵn sàng giải đáp mọi thắc mắc 24/7.</p>
                            <a href="{{ route('contact') }}" class="btn btn-outline-primary rounded-pill py-2 fw-bold">Liên
                                hệ CSKH</a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection