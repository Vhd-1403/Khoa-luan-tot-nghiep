@extends('frontend.layouts.app')

@section('title', 'Chi tiết đơn hàng #' . $order->order_code)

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
            flex-wrap: wrap;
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
            margin-bottom: 20px;
        }

        .acc-card-title {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: -.3px;
            color: #111;
            margin-bottom: 22px;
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

        /* Order Header */
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
            padding-bottom: 22px;
            border-bottom: 1px solid #f1f5f9;
        }

        .order-code-big {
            font-size: 22px;
            font-weight: 900;
            color: #111;
        }

        .order-code-big span {
            color: #0041d0;
        }

        .order-meta {
            font-size: 13px;
            color: #86868b;
            font-weight: 600;
            margin-top: 5px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .status-badge {
            padding: 7px 18px;
            border-radius: 10px;
            font-size: 13px;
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

        /* Timeline */
        .order-timeline {
            display: flex;
            gap: 0;
            margin-bottom: 30px;
        }

        .ot-step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .ot-step::before {
            content: '';
            position: absolute;
            top: 18px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #e5e7eb;
            z-index: 0;
        }

        .ot-step:last-child::before {
            display: none;
        }

        .ot-dot {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid #e5e7eb;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            position: relative;
            z-index: 1;
            font-size: 15px;
            color: #ccc;
            transition: .3s;
        }

        .ot-step.done .ot-dot {
            background: #0041d0;
            border-color: #0041d0;
            color: #fff;
        }

        .ot-step.done::before {
            background: #0041d0;
        }

        .ot-label {
            font-size: 11px;
            font-weight: 700;
            color: #86868b;
        }

        .ot-step.done .ot-label {
            color: #0041d0;
        }

        /* Items table */
        .order-items-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .order-items-table thead th {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #86868b;
            padding: 0 0 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .order-items-table tbody td {
            padding: 16px 0;
            border-bottom: 1px solid #f8fafc;
            vertical-align: middle;
        }

        .order-items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .item-thumb {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
        }

        .item-name {
            font-size: 15px;
            font-weight: 700;
            color: #111;
            line-height: 1.4;
        }

        .item-sku {
            font-size: 12px;
            color: #86868b;
            margin-top: 4px;
            font-weight: 600;
        }

        .item-variant-tag {
            display: inline-block;
            padding: 2px 10px;
            background: #f1f5f9;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #666;
            margin-top: 6px;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="site-breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('account.dashboard') }}">Tài khoản</a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('account.orders') }}">Đơn hàng</a>
            <i class="fas fa-chevron-right"></i>
            <span class="active">Chi tiết #{{ $order->order_code }}</span>
        </div>

        <div class="acc-grid">
            <aside>@include('frontend.account.sidebar')</aside>

            <main>
                {{-- Header --}}
                <div class="acc-card">
                    <div class="order-header">
                        <div>
                            <div class="order-code-big">Đơn hàng <span>#{{ $order->order_code }}</span></div>
                            <div class="order-meta">
                                <span><i class="bi bi-calendar3"></i> {{ $order->created_at->format('d/m/Y H:i') }}</span>
                                <span><i class="bi bi-credit-card"></i>
                                    {{ $order->payment_method ?? 'Chưa xác định' }}</span>
                            </div>
                        </div>
                        @php $s = $order->status; @endphp
                        <span class="status-badge status-{{ $s }}">
                            {{ ['pending' => 'Chờ xử lý', 'processing' => 'Đang xử lý', 'shipped' => 'Đang giao', 'delivered' => 'Đã giao', 'cancelled' => 'Đã hủy'][$s] ?? $s }}
                        </span>
                    </div>

                    {{-- Timeline --}}
                    @php
                        $steps = ['pending', 'processing', 'shipped', 'delivered'];
                        $currentStep = array_search($s, $steps);
                        if ($s === 'cancelled')
                            $currentStep = -1;
                    @endphp
                    @if($s !== 'cancelled')
                        <div class="order-timeline">
                            @foreach(['pending' => ['bi-clock', 'Chờ xử lý'], 'processing' => ['bi-gear', 'Đang xử lý'], 'shipped' => ['bi-truck', 'Đang giao'], 'delivered' => ['bi-check-circle', 'Đã giao hàng']] as $key => [$icon, $label])
                                <div
                                    class="ot-step {{ (array_search($key, $steps) <= $currentStep && $currentStep !== -1) ? 'done' : '' }}">
                                    <div class="ot-dot"><i class="bi {{ $icon }}"></i></div>
                                    <div class="ot-label">{{ $label }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-danger border-0 rounded-4 d-flex align-items-center gap-3">
                            <i class="bi bi-x-circle-fill fs-3"></i>
                            <div>
                                <b class="d-block">ĐƠN HÀNG ĐÃ BỊ HỦY</b>
                                <span class="small font-weight-bold">Rất tiếc, đơn hàng của bạn đã bị hủy. Vui lòng liên hệ CSKH
                                    nếu có thắc mắc.</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Items --}}
                <div class="acc-card">
                    <div class="acc-card-title">Sản phẩm đã đặt</div>
                    <table class="order-items-table">
                        <thead>
                            <tr>
                                <th colspan="2">Sản phẩm</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                @php $product = $item->variant->product ?? null; @endphp
                                <tr>
                                    <td style="width:100px;padding-right:20px;vertical-align:top;">
                                        <img class="item-thumb"
                                            src="{{ $product ? $product->thumbnail_url : 'https://placehold.co/80x80' }}"
                                            alt="">
                                    </td>
                                    <td style="vertical-align:top;">
                                        <div class="item-name">{{ $product->name ?? 'Sản phẩm' }}</div>
                                        <div class="item-sku">SKU: {{ $item->variant->sku ?? '—' }}</div>
                                        @if($item->variant_info)
                                            @php $vInfo = json_decode($item->variant_info, true); @endphp
                                            @if($vInfo && is_array($vInfo))
                                                @foreach($vInfo as $k => $v)
                                                    @if(!in_array(strtolower($k), ['name', 'sku', 'price', 'thumbnail']))
                                                        <div class="item-variant-tag">{{ ucfirst($k) }}: {{ $v }}</div>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center">x{{ $item->quantity }}</td>
                                    <td class="text-end" style="white-space:nowrap;">
                                        {{ number_format($item->price, 0, ',', '.') }}₫</td>
                                    <td class="text-end" style="white-space:nowrap;font-weight:800;">
                                        {{ number_format($item->price * $item->quantity, 0, ',', '.') }}₫</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Totals --}}
                    <div class="mt-4 pt-4 border-top" style="max-width:360px;margin-left:auto;">
                        <div class="order-totals">
                            <div class="ot-row"><span>Tạm
                                    tính:</span><span>{{ number_format($order->total_amount, 0, ',', '.') }}₫</span></div>
                            @if($order->discount_amount > 0)
                                <div class="ot-row" style="color:#16a34a;"><span>Giảm
                                        giá:</span><span>-{{ number_format($order->discount_amount, 0, ',', '.') }}₫</span>
                                </div>
                            @endif
                            @if($order->shipping_fee > 0)
                                <div class="ot-row"><span>Phí vận
                                        chuyển:</span><span>{{ number_format($order->shipping_fee, 0, ',', '.') }}₫</span></div>
                            @endif
                            <div class="ot-row grand"><span>Tổng thanh
                                    toán:</span><span>{{ number_format($order->final_amount, 0, ',', '.') }}₫</span></div>
                        </div>
                    </div>
                </div>

                {{-- Info Blocks --}}
                <div class="acc-card">
                    <div class="acc-card-title">Thông tin giao hàng & thanh toán</div>
                    <div class="info-block-grid">
                        <div class="info-block">
                            <h6><i class="bi bi-geo-alt me-1"></i>Địa chỉ giao hàng</h6>
                            <p>{{ $order->shipping_address ?? 'Chưa có thông tin' }}</p>
                        </div>
                        <div class="info-block">
                            <h6><i class="bi bi-credit-card me-1"></i>Thanh toán</h6>
                            <p>
                                Phương thức: {{ $order->payment_method ?? '—' }}<br>
                                Trạng thái:
                                @if($order->payment_status === 'paid')
                                    <span style="color:#16a34a;font-weight:800;">Đã thanh toán</span>
                                @else
                                    <span style="color:#ea580c;font-weight:800;">Chưa thanh toán</span>
                                @endif
                            </p>
                        </div>
                        @if($order->note)
                            <div class="info-block" style="grid-column:1/-1;">
                                <h6><i class="bi bi-chat-left-text me-1"></i>Ghi chú</h6>
                                <p>{{ $order->note }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="text-center mt-2">
                    <a href="{{ route('account.orders') }}" class="btn btn-outline-secondary rounded-pill px-5 fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách đơn hàng
                    </a>
                </div>
            </main>
        </div>
    </div>
@endsection