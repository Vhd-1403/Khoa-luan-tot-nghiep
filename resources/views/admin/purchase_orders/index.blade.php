@extends('admin.layouts.app')

@section('title', 'Quản lý phiếu nhập kho')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Đơn nhập hàng</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý hồ sơ mua hàng, phiếu nhập kho (PO) và công nợ nhà cung cấp.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.purchase_orders.export', request()->all()) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 md:px-6 rounded-xl inline-flex items-center shadow-lg shadow-emerald-100 transition-all active:scale-95 text-xs md:text-sm uppercase tracking-wider">
            <i class="fas fa-file-excel mr-2"></i> <span class="hidden md:inline">Xuất Excel</span> <span class="md:hidden">Xuất</span>
        </a>
        <a href="{{ route('admin.purchase_orders.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 md:px-6 rounded-xl inline-flex items-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-xs md:text-sm uppercase tracking-wider">
            <i class="fas fa-plus-circle mr-2"></i> <span class="hidden md:inline">Tạo đơn mới</span> <span class="md:hidden">Tạo mới</span>
        </a>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 mb-8 border border-slate-200">
    <form action="{{ route('admin.purchase_orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <div class="space-y-1.5">
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Mã chứng từ</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nhập mã PO..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-4 focus:ring-indigo-100 outline-none">
        </div>
        <div class="space-y-1.5">
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nhà cung cấp</label>
            <select name="supplier_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-100 outline-none cursor-pointer">
                <option value="">Tất cả đối tác</option>
                @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-1.5">
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Từ ngày</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold text-slate-600 outline-none">
        </div>
        <div class="space-y-1.5">
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Đến ngày</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold text-slate-600 outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-slate-900 text-white font-bold py-2.5 rounded-xl hover:bg-black transition-all shadow-md text-xs uppercase tracking-widest">LỌC</button>
            <a href="{{ route('admin.purchase_orders.index') }}" class="bg-slate-100 text-slate-500 font-bold py-2.5 px-4 rounded-xl hover:bg-slate-200 transition-all text-xs uppercase tracking-widest flex items-center justify-center border border-slate-200">Xóa</a>
        </div>
    </form>
</div>

<!-- Purchase Orders Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Mã phiếu / Đối tác</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Giá trị nhập</th>
                    <th class="hidden md:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thời điểm</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($purchaseOrders as $po)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap">
                        <div class="text-[13px] md:text-[14px] font-bold text-indigo-600 uppercase tracking-tight">{{ $po->po_code }}</div>
                        <div class="text-[12px] md:text-[14px] font-bold text-slate-800 leading-snug mt-0.5">{{ $po->supplier->name ?? '---' }}</div>
                        <div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
                            @if($po->status == 'completed')
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded text-[9px] font-bold uppercase border border-emerald-100">Đã xong</span>
                            @else
                                <span class="px-2 py-0.5 bg-amber-50 text-amber-600 rounded text-[9px] font-bold uppercase border border-amber-100">{{ $po->status }}</span>
                            @endif
                            <span class="sm:hidden text-[10px] font-extrabold text-slate-900 font-mono">{{ number_format($po->total_amount, 0, ',', '.') }}đ</span>
                            <span class="md:hidden text-[10px] text-slate-400 font-bold font-mono">{{ $po->created_at->format('d/m/Y') }}</span>
                        </div>
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4 whitespace-nowrap text-center">
                        <div class="text-[14px] font-extrabold text-slate-900 italic font-mono">{{ number_format($po->total_amount, 0, ',', '.') }}đ</div>
                        <div class="text-[9px] text-slate-400 uppercase font-bold tracking-widest mt-0.5">Tổng giá trị</div>
                    </td>
                    <td class="hidden md:table-cell px-8 py-4 whitespace-nowrap text-center">
                        <div class="text-[11px] text-slate-400 font-bold font-mono italic uppercase">
                            {{ $po->created_at->format('d/m/Y') }}
                            <span class="block text-[10px] opacity-70 mt-0.5">{{ $po->created_at->format('H:i') }}</span>
                        </div>
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.purchase_orders.show', $po) }}" class="inline-flex items-center gap-2 bg-indigo-50 text-indigo-600 font-bold py-1.5 md:py-2 px-3 md:px-5 rounded-lg border border-indigo-100 hover:bg-indigo-600 hover:text-white transition-all text-[10px] md:text-[11px] uppercase tracking-widest shadow-sm">
                                <i class="fas fa-file-invoice text-xs md:text-sm"></i> <span class="hidden md:inline">Chi tiết</span>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-file-import text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium uppercase tracking-widest">Chưa có giao dịch nhập hàng nào.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($purchaseOrders->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $purchaseOrders->links() }}
    </div>
    @endif
</div>
@endsection
