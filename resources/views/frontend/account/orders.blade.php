@extends('frontend.layouts.app')

@section('title', 'Đơn hàng của tôi')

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
            padding: 28px;
        }

        .acc-card-title {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: -.3px;
            color: #111;
            margin-bottom: 24px;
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

        /* Filter tabs */
        .order-filter-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .order-tab {
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            border: 1.5px solid #e5e7eb;
            background: #fff;
            color: #666;
            cursor: pointer;
            text-decoration: none;
            transition: .2s;
        }

        .order-tab:hover {
            border-color: #0041d0;
            color: #0041d0;
        }

        .order-tab.active {
            background: #0041d0;
            color: #fff;
            border-color: #0041d0;
        }

        /* Order row cards */
        .order-card {
            border: 1px solid #f1f5f9;
            border-radius: 18px;
            padding: 20px 24px;
            margin-bottom: 14px;
            transition: .2s;
        }

        .order-card:hover {
            border-color: #0041d0;
            box-shadow: 0 4px 20px rgba(0, 65, 208, .06);
        }

        .order-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .order-code {
            font-size: 15px;
            font-weight: 800;
            color: #0041d0;
        }

        .order-date {
            font-size: 13px;
            color: #86868b;
            font-weight: 600;
        }

        .status-badge {
            padding: 5px 14px;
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

        .order-items-preview {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .order-thumb {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
            object-fit: cover;
            background: #f8fafc;
        }

        .order-item-name {
            font-size: 14px;
            font-weight: 700;
            color: #333;
            line-height: 1.3;
        }

        .order-item-qty {
            font-size: 13px;
            color: #86868b;
        }

        .order-more-badge {
            padding: 4px 12px;
            background: #f1f5f9;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            color: #666;
        }

        .order-card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f1f5f9;
            padding-top: 14px;
        }

        .order-total {
            font-size: 16px;
            font-weight: 900;
            color: #d70018;
        }

        .order-total span {
            font-size: 13px;
            color: #86868b;
            font-weight: 600;
        }

        /* Empty */
        .acc-empty {
            text-align: center;
            padding: 60px 20px;
        }

        .acc-empty i {
            font-size: 56px;
            opacity: .15;
        }

        .acc-empty p {
            font-size: 15px;
            font-weight: 700;
            color: #86868b;
            margin-top: 16px;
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
            <span class="active">Đơn hàng của tôi</span>
        </div>

        <div class="acc-grid">
            <aside>@include('frontend.account.sidebar')</aside>

            <main>
                <div class="acc-card">
                    <div class="acc-card-title">Đơn hàng của tôi</div>

                    {{-- Filter Tabs --}}
                    <div class="order-filter-tabs">
                        <a href="{{ route('account.orders') }}"
                            class="order-tab {{ !request('status') ? 'active' : '' }}">Tất cả</a>
                        <a href="{{ route('account.orders', ['status' => 'pending']) }}"
                            class="order-tab {{ request('status') == 'pending' ? 'active' : '' }}">Chờ xử lý</a>
                        <a href="{{ route('account.orders', ['status' => 'processing']) }}"
                            class="order-tab {{ request('status') == 'processing' ? 'active' : '' }}">Đang chuẩn bị</a>
                        <a href="{{ route('account.orders', ['status' => 'shipped']) }}"
                            class="order-tab {{ request('status') == 'shipped' ? 'active' : '' }}">Đang giao</a>
                        <a href="{{ route('account.orders', ['status' => 'delivered']) }}"
                            class="order-tab {{ request('status') == 'delivered' ? 'active' : '' }}">Đã giao</a>
                        <a href="{{ route('account.orders', ['status' => 'cancelled']) }}"
                            class="order-tab {{ request('status') == 'cancelled' ? 'active' : '' }}">Đã hủy</a>
                    </div>

                    @forelse($orders as $order)
                        <div class="order-card">
                            <div class="order-card-top">
                                <div>
                                    <div class="order-code">#{{ $order->order_code }}</div>
                                    <div class="order-date"><i class="bi bi-calendar3" style="font-size:12px;"></i>
                                        {{ $order->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                                @php $s = $order->status; @endphp
                                <span class="status-badge status-{{ $s }}">
                                    {{ ['pending' => 'Chờ xử lý', 'processing' => 'Đang chuẩn bị', 'shipped' => 'Đang giao', 'delivered' => 'Đã giao', 'cancelled' => 'Đã hủy'][$s] ?? $s }}
                                </span>
                            </div>

                            {{-- Items preview --}}
                            @if($order->items && $order->items->count() > 0)
                                <div class="order-items-preview">
                                    @foreach($order->items->take(3) as $item)
                                        @php $thumb = $item->variant->product->thumbnail_url ?? null; @endphp
                                        @if($thumb)
                                            <img class="order-thumb" src="{{ $thumb }}" alt="">
                                        @endif
                                    @endforeach
                                    @if($order->items->count() > 1)
                                        <div>
                                            <div class="order-item-name">{{ $order->items->first()->variant->product->name ?? '—' }}
                                            </div>
                                            @if($order->items->count() > 1)
                                                <span class="order-more-badge">+{{ $order->items->count() - 1 }} sản phẩm khác</span>
                                            @endif
                                        </div>
                                    @else
                                        <div>
                                            <div class="order-item-name">{{ $order->items->first()->variant->product->name ?? '—' }}
                                            </div>
                                            <div class="order-item-qty">x{{ $order->items->first()->quantity }}</div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="order-card-bottom">
                                <div>
                                    <span class="order-total"><span>Tổng cộng:
                                        </span>{{ number_format($order->final_amount, 0, ',', '.') }}₫</span>
                                </div>
                                <a href="{{ route('account.orders.show', $order->order_code) }}"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold">Xem chi tiết</a>
                            </div>
                        </div>
                    @empty
                        <div class="acc-empty">
                            <i class="bi bi-box-open"></i>
                            <p>Không có đơn hàng nào{{ request('status') ? ' ở trạng thái này' : '' }}.</p>
                            <a href="{{ route('products.all') }}" class="btn btn-primary rounded-pill px-5 fw-bold">Mua sắm
                                ngay</a>
                        </div>
                    @endforelse

                    {{-- Pagination --}}
                    @if($orders->hasPages())
                        <div class="mt-4">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
@endsection