@extends('admin.layouts.app')

@section('title', 'Chi tiết đơn nhập hàng - ' . $purchaseOrder->po_code)

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Chi tiết đơn nhập hàng</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Thông tin chi tiết phiếu PO và danh sách sản phẩm đã nhập kho.</p>
    </div>
    <a href="{{ route('admin.purchase_orders.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors uppercase tracking-tight">
        <i class="fas fa-arrow-left mr-2 font-black italic"></i> Quay lại
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-200 flex justify-between items-center italic">
                <h2 class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em]">Danh sách sản phẩm nhập</h2>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">SL: {{ $purchaseOrder->details->count() }} mặt hàng</div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50/30">
                        <tr>
                            <th class="px-4 md:px-6 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Sản phẩm</th>
                            <th class="hidden sm:table-cell px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Giá nhập</th>
                            <th class="px-4 md:px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Số lượng</th>
                            <th class="px-4 md:px-6 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($purchaseOrder->details as $detail)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="px-4 md:px-6 py-4">
                                <div class="text-[13px] md:text-[14px] font-bold text-slate-800 leading-snug">{{ $detail->variant->product->name ?? 'N/A' }}</div>
                                <div class="text-[9px] md:text-[10px] text-slate-400 font-mono tracking-tighter uppercase mt-1 px-1.5 py-0.5 bg-slate-50 border border-slate-100 rounded inline-block italic">SKU: {{ $detail->variant->sku ?? 'N/A' }}</div>
                                <div class="sm:hidden text-[11px] text-indigo-600 font-bold mt-1">{{ number_format($detail->import_price, 0, ',', '.') }}đ</div>
                            </td>
                            <td class="hidden sm:table-cell px-6 py-4 whitespace-nowrap text-center">
                                <span class="text-[13px] font-bold text-slate-600 italic">{{ number_format($detail->import_price, 0, ',', '.') }}đ</span>
                            </td>
                            <td class="px-4 md:px-6 py-4 whitespace-nowrap text-center">
                                <span class="text-[13px] font-extrabold text-slate-800">x{{ $detail->quantity }}</span>
                            </td>
                            <td class="px-4 md:px-6 py-4 whitespace-nowrap text-right">
                                <span class="text-[14px] font-extrabold text-slate-900 font-mono">{{ number_format($detail->import_price * $detail->quantity, 0, ',', '.') }}đ</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 md:px-8 py-6 bg-slate-50 border-t border-slate-200 flex justify-end items-center gap-3 md:gap-6">
                <span class="text-[10px] md:text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tổng tiền:</span>
                <span class="text-[18px] md:text-[20px] font-black text-indigo-600 font-mono italic">{{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}đ</span>
            </div>
        </div>
    </div>

    <!-- Info Sidebar -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 space-y-6">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 italic">
                    <i class="fas fa-circle-info text-indigo-400 text-sm"></i>
                    <h3 class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none">Thông tin chung</h3>
                </div>
                
                <div class="space-y-5">
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1.5 ml-1">Nhà cung cấp</p>
                        <div class="px-4 py-3 bg-slate-50 rounded-xl border border-slate-100 text-[13px] font-extrabold text-slate-800 uppercase tracking-tight">
                            {{ $purchaseOrder->supplier->name ?? '---' }}
                        </div>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1.5 ml-1">Mã chứng từ (PO)</p>
                        <div class="px-4 py-3 bg-indigo-50/30 rounded-xl border border-indigo-100 text-[14px] font-black text-indigo-600 font-mono uppercase italic">
                            {{ $purchaseOrder->po_code }}
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1.5 ml-1">Ngày nhập</p>
                            <p class="text-[13px] font-bold text-slate-700 ml-1">{{ $purchaseOrder->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1.5 ml-1">Giờ nhập</p>
                            <p class="text-[13px] font-bold text-slate-700 ml-1 italic">{{ $purchaseOrder->created_at->format('H:i:s') }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1.5 ml-1">Trạng thái phiếu</p>
                        <div class="inline-flex px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold uppercase border border-emerald-100 tracking-wider">
                            <i class="fas fa-check-circle mr-1.5 mt-0.5"></i> Đã hoàn tất nhập kho
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 rounded-2xl shadow-xl p-6 text-white border border-slate-800 relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-white/5 text-6xl rotate-12 group-hover:rotate-0 transition-transform duration-500 italic">
                <i class="fas fa-shield-halved"></i>
            </div>
            <h4 class="text-[11px] font-bold uppercase tracking-[0.2em] text-indigo-300 mb-3 ml-1 italic">Ghi chú vận hành</h4>
            <p class="text-[12px] text-slate-400 leading-relaxed font-medium italic opacity-80 decoration-slate-600">
                Chứng từ này đã được hệ thống xác nhận. Số lượng tồn kho đã được cộng trực tiếp vào từng phiên bản sản phẩm tương ứng.
            </p>
        </div>
    </div>
</div>
@endsection
