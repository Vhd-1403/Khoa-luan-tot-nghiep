@extends('admin.layouts.app')

@section('title', 'Quản lý đơn hàng')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Danh sách đơn hàng</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Theo dõi doanh thu, vận chuyển và xử lý đơn hàng của hệ thống.</p>
    </div>
    <a href="{{ route('admin.orders.export', request()->all()) }}" class="bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center transition-all border border-emerald-100 text-sm">
        <i class="fas fa-file-csv mr-2"></i> XUẤT BÁO CÁO
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 mb-8 border border-slate-200">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <div class="sm:col-span-1 lg:col-span-1">
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Tìm kiếm</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Mã đơn, Tên KH..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Trạng thái</label>
            <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                <option value="">Tất cả</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Đang giao</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Đã giao</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Từ ngày</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Đến ngày</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-slate-800 text-white font-bold py-2 rounded-lg hover:bg-slate-900 transition text-sm"> Lọc </button>
            <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 bg-slate-100 text-slate-500 font-bold rounded-lg hover:bg-slate-200 transition text-sm flex items-center justify-center">Hủy</a>
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-6 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Mã đơn / Khách</th>
                    <th class="px-4 md:px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tổng tiền</th>
                    <th class="hidden sm:table-cell px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thanh toán</th>
                    <th class="px-4 md:px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Trạng thái</th>
                    <th class="px-4 md:px-6 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($orders as $order)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-6 py-4">
                        <div class="text-[14px] font-bold text-indigo-600">#{{ $order->order_code }}</div>
                        <div class="text-[12px] text-slate-800 font-bold mt-0.5">{{ $order->customer_name }}</div>
                        <div class="text-[10px] text-slate-400 font-medium mt-0.5"><i class="far fa-clock mr-1"></i> {{ $order->created_at->format('d/m/Y H:i') }}</div>
                        <div class="sm:hidden mt-2">
                            <span class="px-2 py-0.5 bg-slate-50 text-slate-500 rounded text-[9px] font-bold border border-slate-200 uppercase">
                                {{ $order->payment_method }}
                            </span>
                        </div>
                    </td>
                    <td class="px-4 md:px-6 py-4 text-center">
                        <div class="text-[14px] font-bold text-slate-900">{{ number_format($order->final_amount, 0, ',', '.') }}đ</div>
                        <div class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Thành tiền</div>
                    </td>
                    <td class="hidden sm:table-cell px-6 py-4 text-center">
                        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-tight mb-1">{{ $order->payment_method }}</div>
                        @php
                            $pStyles = ['paid' => 'text-emerald-500', 'unpaid' => 'text-rose-500', 'partially_paid' => 'text-amber-500'];
                            $pLabels = ['paid' => 'Đã xong', 'unpaid' => 'Chưa trả', 'partially_paid' => 'Đã cọc'];
                        @endphp
                        <div class="text-[9px] font-extrabold uppercase {{ $pStyles[$order->payment_status] ?? 'text-slate-400' }}">
                            {{ $pLabels[$order->payment_status] ?? $order->payment_status }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @php
                            $statusConfig = [
                                'pending' => ['label' => 'CHỜ XỬ LÝ', 'class' => 'bg-amber-50 text-amber-600 border-amber-100'],
                                'processing' => ['label' => 'ĐANG XỬ LÝ', 'class' => 'bg-indigo-50 text-indigo-600 border-indigo-100'],
                                'shipped' => ['label' => 'ĐANG GIAO', 'class' => 'bg-blue-50 text-blue-600 border-blue-100'],
                                'delivered' => ['label' => 'ĐÃ GIAO', 'class' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
                                'cancelled' => ['label' => 'ĐÃ HỦY', 'class' => 'bg-rose-50 text-rose-600 border-rose-100'],
                            ];
                            $config = $statusConfig[$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-50 text-slate-500 border-slate-200'];
                        @endphp
                        <span class="px-2.5 py-1 {{ $config['class'] }} rounded-md font-bold text-[10px] border">
                            {{ $config['label'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.orders.show', $order) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100" title="Chi tiết">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <a href="{{ route('admin.orders.edit', $order) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition duration-200 border border-blue-100" title="Cập nhật">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-receipt text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium">Không tìm thấy dữ liệu đơn hàng phù hợp.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
