@extends('admin.layouts.app')

@section('title', 'Quản lý mã giảm giá')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Danh sách mã giảm giá</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý các chương trình khuyến mãi, Voucher và mã ưu đãi dành cho khách hàng.</p>
    </div>
    <a href="{{ route('admin.coupons.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-sm uppercase tracking-wider">
        <i class="fas fa-ticket-simple mr-2 text-lg"></i> Tạo mã mới
    </a>
</div>

<!-- Coupons Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Mã Voucher / Loại</th>
                    <th class="px-4 md:px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Giá trị ưu đãi</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Sử dụng / Giới hạn</th>
                    <th class="hidden md:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Hạn sử dụng</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($coupons as $coupon)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center bg-indigo-50 text-indigo-600 rounded-xl mr-3 md:mr-4 border border-indigo-100 shadow-sm">
                                <i class="fas fa-percent text-xs md:text-sm"></i>
                            </div>
                            <div>
                                <div class="text-[13px] md:text-[14px] font-extrabold text-indigo-600 font-mono uppercase tracking-tighter">{{ $coupon->code }}</div>
                                <div class="text-[9px] md:text-[11px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">
                                    {{ $coupon->type == 'fixed' ? 'Giảm tiền mặt' : 'Giảm %' }}
                                </div>
                                <div class="sm:hidden mt-1.5 flex flex-col gap-1">
                                    <div class="text-[10px] text-slate-500 font-bold flex items-center gap-1">
                                        <i class="fas fa-users-gear text-[9px] text-slate-300"></i> {{ $coupon->used_count }}/{{ $coupon->usage_limit ?? '∞' }}
                                    </div>
                                    <div class="text-[10px] text-slate-500 font-bold flex items-center gap-1 {{ $coupon->end_date && $coupon->end_date->isPast() ? 'text-rose-500' : '' }}">
                                        <i class="far fa-clock text-[9px] text-slate-300"></i> {{ $coupon->end_date ? $coupon->end_date->format('d/m/Y') : '∞' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 md:px-8 py-4 text-center">
                        <div class="text-[14px] md:text-[15px] font-extrabold text-slate-800">
                            @if($coupon->type == 'percent')
                                {{ $coupon->value }}%
                            @else
                                {{ number_format($coupon->value, 0, ',', '.') }}đ
                            @endif
                        </div>
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4">
                        <div class="max-w-[120px] mx-auto">
                            <div class="flex justify-between items-center mb-1.5 px-0.5">
                                <span class="text-[11px] font-bold text-slate-700">{{ $coupon->used_count }}</span>
                                <span class="text-[11px] font-bold text-slate-300">/ {{ $coupon->usage_limit ?? '∞' }}</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden border border-slate-50">
                                @php
                                    $percentage = $coupon->usage_limit ? ($coupon->used_count / $coupon->usage_limit * 100) : 0;
                                    if($percentage > 100) $percentage = 100;
                                @endphp
                                <div class="bg-indigo-500 h-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden md:table-cell px-8 py-4 text-center whitespace-nowrap">
                        @if($coupon->end_date && $coupon->end_date->isPast())
                            <span class="px-2.5 py-1 bg-rose-50 text-rose-600 rounded-md font-bold text-[10px] uppercase border border-rose-100">Hết hạn</span>
                        @else
                            <div class="text-[12px] font-bold text-slate-500 italic flex items-center justify-center gap-1.5">
                                <i class="far fa-clock text-[10px] text-slate-300"></i>
                                {{ $coupon->end_date ? $coupon->end_date->format('d/m/Y') : 'Vô thời hạn' }}
                            </div>
                        @endif
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="w-9 h-9 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100" title="Sửa">
                                <i class="fas fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100" onclick="return confirm('Bạn có chắc muốn xóa mã giảm giá này?')" title="Xóa">
                                    <i class="fas fa-trash-can text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-ticket-simple text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium">Hệ thống chưa thiết lập mã giảm giá nào.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($coupons->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $coupons->links() }}
    </div>
    @endif
</div>
@endsection
