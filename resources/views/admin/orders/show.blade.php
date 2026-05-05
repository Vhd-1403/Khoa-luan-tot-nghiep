@extends('admin.layouts.app')

@section('title', 'Chi tiết đơn hàng #' . $order->order_code)

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Chi tiết đơn hàng #{{ $order->order_code }}</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Thông tin giao dịch và trạng thái vận chuyển chi tiết.</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl shadow-lg shadow-indigo-100 text-[13px] font-bold hover:bg-indigo-700 transition-all active:scale-95 inline-flex items-center">
            <i class="fas fa-print mr-2"></i> IN HÓA ĐƠN
        </a>
        <a href="{{ route('admin.orders.index') }}" class="px-5 py-2.5 bg-white border border-slate-200 rounded-xl shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors inline-flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Quay lại
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-8">
        <!-- Bảng kê mặt hàng -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/30">
                <div class="flex items-center gap-3">
                    <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Mặt hàng đã mua</h2>
                </div>
                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-bold border border-indigo-100 uppercase">
                    {{ count($order->details) }} sản phẩm
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Sản phẩm</th>
                            <th class="px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Đơn giá</th>
                            <th class="px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Số lượng</th>
                            <th class="px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 bg-white">
                        @foreach($order->details as $detail)
                        <tr class="group hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-100 shadow-sm flex-shrink-0">
                                        <img src="{{ $detail->variant->variant_image ?? $detail->variant->product->thumbnail }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="text-[14px] font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $detail->variant->product->name }}</div>
                                        <div class="text-[11px] text-slate-400 font-medium">Mã SKU: {{ $detail->variant->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-center text-[13px] font-bold text-slate-700">
                                {{ number_format($detail->price, 0, ',', '.') }}đ
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="px-2.5 py-1 bg-slate-100 rounded-lg text-[11px] font-bold text-slate-500">x{{ $detail->quantity }}</span>
                            </td>
                            <td class="px-8 py-5 text-right text-[14px] font-extrabold text-slate-900">
                                {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}đ
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="p-8 bg-slate-50/30 border-t border-slate-100 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-[12px] font-bold text-slate-400 uppercase tracking-wider">Tạm tính hàng</span>
                    <span class="text-[16px] font-bold text-slate-700">{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[12px] font-bold text-rose-400 uppercase tracking-wider">Giảm giá @if($order->coupon) ({{ $order->coupon->code }}) @endif</span>
                    <span class="text-[16px] font-bold text-rose-500">-{{ number_format($order->discount_amount, 0, ',', '.') }}đ</span>
                </div>
                @if($order->shipping_fee > 0)
                <div class="flex justify-between items-center">
                    <span class="text-[12px] font-bold text-slate-500 uppercase tracking-wider">Phí vận chuyển</span>
                    <span class="text-[16px] font-bold text-slate-600">+{{ number_format($order->shipping_fee, 0, ',', '.') }}đ</span>
                </div>
                @endif
                @if($order->tax_amount > 0)
                <div class="flex justify-between items-center">
                    <span class="text-[12px] font-bold text-slate-500 uppercase tracking-wider">Thuế VAT ({{ $settings['vat_rate'] ?? 10 }}%)</span>
                    <span class="text-[16px] font-bold text-slate-600">+{{ number_format($order->tax_amount, 0, ',', '.') }}đ</span>
                </div>
                @endif
                <div class="flex justify-between items-center pt-4 border-t border-slate-200">
                    <span class="text-[14px] font-extrabold text-slate-900 uppercase tracking-tight">Tổng cộng cuối cùng</span>
                    <span class="text-3xl font-extrabold text-indigo-600 tracking-tight">{{ number_format($order->final_amount, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-8">
        <!-- Cập nhật trạng thái -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight mb-6 flex items-center gap-3">
                <span class="w-1.5 h-6 bg-amber-500 rounded-full"></span>
                Xử lý đơn hàng
            </h3>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Trạng thái hiện tại</label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-100 outline-none transition-all cursor-pointer">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>CHỜ XỬ LÝ</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>ĐANG XỬ LÝ</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>ĐANG GIAO HÀNG</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>ĐÃ GIAO HÀNG</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>ĐÃ HỦY ĐƠN</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Trạng thái thanh toán</label>
                    <select name="payment_status" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-100 outline-none transition-all cursor-pointer">
                        <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>CHƯA THANH TOÁN</option>
                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>ĐÃ THANH TOÁN</option>
                        <option value="partially_paid" {{ $order->payment_status == 'partially_paid' ? 'selected' : '' }}>THANH TOÁN MỘT PHẦN</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-slate-900 text-white font-bold py-3 rounded-xl text-xs hover:bg-black transition shadow-lg active:scale-95 flex items-center justify-center gap-2 uppercase tracking-widest">
                    <i class="fas fa-rotate mr-1"></i> Cập nhật ngay
                </button>
            </form>
        </div>

        <!-- Thông tin khách hàng -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight mb-6 flex items-center gap-3">
                <span class="w-1.5 h-6 bg-indigo-500 rounded-full"></span>
                Thông tin người mua
            </h3>
            <div class="space-y-6">
                <div>
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.1em] mb-1">Họ và tên</div>
                    <div class="text-[14px] font-bold text-slate-800">{{ $order->customer_name ?? 'Khách vãng lai' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.1em] mb-1">Địa chỉ Email</div>
                    <div class="text-[13px] font-medium text-slate-600 underline decoration-slate-200 underline-offset-4">{{ $order->customer_email ?? 'N/A' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.1em] mb-1">Phương thức thanh toán</div>
                    <div class="inline-block px-3 py-1 bg-slate-900 text-white rounded-lg text-[10px] font-bold uppercase tracking-wider">{{ $order->payment_method }}</div>
                </div>
                @if($order->note)
                <div class="pt-4 border-t border-slate-100">
                    <div class="text-[10px] font-bold text-amber-500 uppercase tracking-[0.1em] mb-2">Ghi chú từ khách hàng:</div>
                    <p class="p-4 bg-amber-50 border border-amber-100 rounded-xl text-[12px] font-medium text-amber-900 leading-relaxed italic">"{{ $order->note }}"</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
