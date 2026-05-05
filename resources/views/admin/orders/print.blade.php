<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn #{{ $order->order_code }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; line-height: 1.6; margin: 0; padding: 20px; background: #f9f9f9; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); background: #fff; border-radius: 8px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; border-bottom: 2px solid #4f46e5; padding-bottom: 20px; }
        .company-info h1 { margin: 0; color: #4f46e5; font-size: 28px; text-transform: uppercase; }
        .invoice-title { text-align: right; }
        .invoice-title h2 { margin: 0; color: #666; font-size: 24px; }
        .details-grid { display: grid; grid-cols: 1fr 1fr; gap: 40px; margin-bottom: 40px; }
        .info-col h3 { font-size: 14px; text-transform: uppercase; color: #999; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; margin-bottom: 30px; }
        table th { background: #f3f4f6; color: #374151; font-weight: bold; padding: 12px; border: 1px solid #e5e7eb; }
        table td { padding: 12px; border: 1px solid #e5e7eb; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals { float: right; width: 300px; }
        .total-row { display: flex; justify-content: space-between; padding: 10px 0; }
        .total-row.final { border-top: 2px solid #4f46e5; margin-top: 10px; font-weight: bold; font-size: 18px; color: #4f46e5; }
        .footer { clear: both; margin-top: 60px; text-align: center; color: #999; font-size: 12px; border-top: 1px solid #eee; padding-top: 20px; }
        .btn-print { background: #4f46e5; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px; font-weight: bold; display: inline-block; text-decoration: none; }
        @media print {
            .btn-print { display: none; }
            body { background: #fff; padding: 0; }
            .invoice-box { border: none; box-shadow: none; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <a href="javascript:window.print()" class="btn-print">In hóa đơn này</a>
        
        <div class="header">
            <div class="company-info">
                <h1>{{ $settings['company_name'] ?? 'ELECTROPRO' }}</h1>
                <p>{{ $settings['site_title'] ?? 'Hệ thống bán lẻ điện thoại & Laptop' }}<br>Địa chỉ: {{ $settings['address'] ?? 'N/A' }}<br>Hotline: {{ $settings['phone'] ?? 'N/A' }}</p>
            </div>
            <div class="invoice-title">
                <h2>HÓA ĐƠN BÁN HÀNG</h2>
                <p>Mã đơn: <strong>#{{ $order->order_code }}</strong><br>Ngày lập: {{ $order->created_at->format('d/m/Y') }}</p>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
            <div class="info-col" style="flex: 1;">
                <h3>Khách hàng</h3>
                <p><strong>{{ $order->user->name ?? 'N/A' }}</strong><br>Email: {{ $order->user->email ?? 'N/A' }}<br>SĐT: {{ $order->user->phone ?? 'N/A' }}</p>
            </div>
            <div class="info-col" style="flex: 1; text-align: right;">
                <h3>Thanh toán & Giao hàng</h3>
                <p>Phương thức: <strong>{{ strtoupper($order->payment_method) }}</strong><br>Trạng thái: {{ $order->payment_status == 'paid' ? 'Đã thanh toán' : ($order->payment_status == 'partially_paid' ? 'Đã cọc' : 'Chưa thu') }}<br>Địa chỉ: {{ $order->shipping_address ?? 'Tại cửa hàng' }}</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">STT</th>
                    <th>Sản phẩm</th>
                    <th class="text-center" style="width: 100px;">Đơn giá</th>
                    <th class="text-center" style="width: 60px;">SL</th>
                    <th class="text-right" style="width: 120px;">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->details as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $detail->variant->product->name }}</strong><br>
                        <small>Phiên bản: {{ $detail->variant->sku }}</small>
                    </td>
                    <td class="text-center">{{ number_format($detail->price, 0, ',', '.') }}đ</td>
                    <td class="text-center">{{ $detail->quantity }}</td>
                    <td class="text-right">{{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}đ</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="total-row">
                <span>Tạm tính hàng:</span>
                <span>{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
            </div>
            <div class="total-row">
                <span>Giảm giá @if($order->coupon) ({{ $order->coupon->code }}) @endif:</span>
                <span class="text-rose-500">-{{ number_format($order->discount_amount, 0, ',', '.') }}đ</span>
            </div>
            @if($order->shipping_fee > 0)
            <div class="total-row">
                <span>Phí vận chuyển:</span>
                <span>+{{ number_format($order->shipping_fee, 0, ',', '.') }}đ</span>
            </div>
            @endif
            @if($order->tax_amount > 0)
            <div class="total-row">
                <span>Thuế VAT:</span>
                <span>+{{ number_format($order->tax_amount, 0, ',', '.') }}đ</span>
            </div>
            @endif
            <div class="total-row final">
                <span>TỔNG THANH TOÁN:</span>
                <span>{{ number_format($order->final_amount, 0, ',', '.') }}đ</span>
            </div>
        </div>

        <div style="display: flex; gap: 40px; margin-top: 40px;">
            <div style="flex: 1;">
                <p><strong>Ghi chú:</strong> {{ $order->note ?? 'Không có' }}</p>
                @if($order->payment_method == 'transfer')
                <div style="margin-top: 20px; padding: 15px; border: 1px dashed #4f46e5; border-radius: 8px; background: #f5f3ff;">
                    <h3 style="font-size: 12px; margin-top: 0; color: #4f46e5;">THÔNG TIN CHUYỂN KHOẢN</h3>
                    <p style="font-size: 11px; margin-bottom: 0; line-height: 1.6; white-space: pre-line;">
                        {!! $settings['bank_info'] ?? 'N/A' !!}
                        Nội dung: <strong>{{ $order->order_code }}</strong>
                    </p>
                </div>
                @endif
            </div>
            <div style="flex: 1; text-align: right; font-size: 13px;">
                <p>Hotline: {{ $settings['phone'] ?? 'N/A' }}</p>
                <p>Facebook: {{ $settings['facebook_url'] ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="footer">
            <p>Cảm ơn quý khách đã tin mua tại {{ $settings['company_name'] ?? 'ElectroPro' }}!<br>Sản phẩm được bảo hành theo chính sách của nhà sản xuất.</p>
        </div>
    </div>
</body>
</html>
