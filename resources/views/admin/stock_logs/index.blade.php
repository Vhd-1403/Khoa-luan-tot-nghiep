@extends('admin.layouts.app')

@section('title', 'Nhật ký biến động kho hàng')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Biến động tồn kho</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Theo dõi lịch sử giao dịch xuất nhập kho, điều chỉnh tồn kho và kiểm kê.</p>
    </div>
    <a href="{{ route('admin.stock_logs.export', request()->all()) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 md:px-6 rounded-xl inline-flex items-center shadow-lg shadow-emerald-100 transition-all active:scale-95 text-xs md:text-sm uppercase tracking-wider">
        <i class="fas fa-file-export mr-2"></i> <span class="hidden md:inline">Xuất dữ liệu</span> <span class="md:hidden">Xuất</span>
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 mb-8 border border-slate-200">
    <form action="{{ route('admin.stock_logs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <div class="space-y-1.5">
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Tìm kiếm sản phẩm</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tên sản phẩm, SKU..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-4 focus:ring-indigo-100 outline-none">
        </div>
        <div class="space-y-1.5">
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Loại giao dịch</label>
            <select name="type" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-100 outline-none cursor-pointer">
                <option value="">Tất cả biến động</option>
                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Nhập kho (+)</option>
                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Xuất kho (-)</option>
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
            <a href="{{ route('admin.stock_logs.index') }}" class="bg-slate-100 text-slate-500 font-bold py-2.5 px-4 rounded-xl hover:bg-slate-200 transition-all text-xs uppercase tracking-widest flex items-center justify-center border border-slate-200">Xóa</a>
        </div>
    </form>
</div>

<!-- Stock Logs Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Biến động</th>
                    <th class="px-3 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Sản phẩm</th>
                    <th class="px-3 md:px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thay đổi</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tồn sau GD</th>
                    <th class="hidden md:table-cell px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Chi chú</th>
                    <th class="hidden lg:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thời điểm</th>
                </tr>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($logs as $log)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap">
                        @if($log->type == 'in')
                            <span class="px-2 md:px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg font-bold text-[9px] md:text-[10px] uppercase border border-emerald-100 flex items-center justify-center w-20 md:w-28 italic">
                                <i class="fas fa-arrow-right-to-bracket mr-1 md:mr-1.5 text-[8px] md:text-[9px]"></i> NHẬP
                            </span>
                        @else
                            <span class="px-2 md:px-3 py-1 bg-rose-50 text-rose-600 rounded-lg font-bold text-[9px] md:text-[10px] uppercase border border-rose-100 flex items-center justify-center w-20 md:w-28 italic">
                                <i class="fas fa-arrow-right-from-bracket mr-1 md:mr-1.5 text-[8px] md:text-[9px]"></i> XUẤT
                            </span>
                        @endif
                    </td>
                    <td class="px-3 md:px-8 py-4 whitespace-nowrap">
                        <div class="text-[13px] md:text-[14px] font-bold text-slate-800 leading-snug truncate max-w-[120px] md:max-w-xs">{{ $log->variant->product->name ?? 'N/A' }}</div>
                        <div class="text-[9px] md:text-[10px] text-slate-400 font-mono tracking-tighter uppercase mt-1 px-1.5 py-0.5 bg-slate-50 border border-slate-100 rounded inline-block">SKU: {{ $log->variant->sku ?? 'N/A' }}</div>
                        <div class="lg:hidden mt-2 text-[10px] text-slate-400 font-bold font-mono">{{ $log->created_at->format('d/m/Y H:i') }}</div>
                    </td>
                    <td class="px-3 md:px-8 py-4 whitespace-nowrap text-center">
                        <span class="text-[14px] md:text-[15px] font-extrabold {{ $log->type == 'in' ? 'text-emerald-600' : 'text-rose-500' }}">
                            {{ $log->type == 'in' ? '+' : '-' }}{{ $log->quantity }}
                        </span>
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4 whitespace-nowrap text-center">
                        <div class="text-[14px] font-extrabold text-slate-900 font-mono">{{ $log->remaining_stock }}</div>
                        <div class="text-[9px] text-slate-300 font-bold uppercase tracking-widest mt-0.5">TỒN CUỐI</div>
                    </td>
                    <td class="hidden md:table-cell px-8 py-4 max-w-xs">
                        <div class="text-[12px] text-slate-500 font-medium italic line-clamp-2 leading-relaxed">
                            {{ $log->note ?? '---' }}
                        </div>
                    </td>
                    <td class="hidden lg:table-cell px-8 py-4 whitespace-nowrap text-center">
                        <div class="text-[11px] text-slate-400 font-bold font-mono italic uppercase">
                            {{ $log->created_at->format('d/m/Y') }}
                            <span class="block text-[10px] opacity-70 mt-0.5">{{ $log->created_at->format('H:i:s') }}</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-20 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-clock-rotate-left text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium uppercase tracking-widest">Không có dữ liệu lịch sử kho.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection
