@extends('admin.layouts.app')

@section('title', 'Quản lý đánh giá khách hàng')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Quản lý đánh giá</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Theo dõi phản hồi, xếp hạng sao và nhận xét từ khách hàng về sản phẩm.</p>
    </div>
</div>

<!-- Reviews Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Sản phẩm đánh giá</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Khách hàng</th>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Xếp hạng & Nhận xét</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($reviews as $review)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4">
                        <div class="text-[13px] md:text-[14px] font-bold text-indigo-600 group-hover:text-indigo-700 transition-colors uppercase tracking-tight truncate max-w-[120px] md:max-w-none">{{ $review->product->name ?? 'N/A' }}</div>
                        <div class="text-[9px] md:text-[10px] text-slate-400 font-bold mt-0.5 tracking-widest uppercase italic">ID: #{{ $review->id }}</div>
                        <div class="sm:hidden mt-2 text-[11px] text-slate-700 font-bold italic">{{ $review->user->name ?? 'Ẩn danh' }}</div>
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4">
                        <div class="text-[14px] font-bold text-slate-800 leading-snug">{{ $review->user->name ?? 'Ẩn danh' }}</div>
                        <div class="text-[11px] text-emerald-600 font-bold uppercase tracking-wider mt-0.5 flex items-center gap-1">
                            <i class="fas fa-check-circle text-[10px]"></i> Người mua thực tế
                        </div>
                    </td>
                    <td class="px-4 md:px-8 py-4 text-[13px] text-slate-700">
                        <div class="flex text-amber-400 text-[10px] md:text-[11px] mb-1.5 gap-0.5">
                            @for($i=0; $i<5; $i++)
                                <i class="{{ $i < $review->rating ? 'fas' : 'far' }} fa-star"></i>
                            @endfor
                        </div>
                        <div class="text-[12px] md:text-[13px] text-slate-600 font-medium line-clamp-2 leading-relaxed italic border-l-2 border-slate-100 pl-3">
                            "{{ $review->comment }}"
                        </div>
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end opacity-80 group-hover:opacity-100 transition-opacity">
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100 shadow-sm" onclick="return confirm('Xác nhận xóa đánh giá này?')" title="Xóa">
                                    <i class="fas fa-trash-can text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-8 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-comment-slash text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium uppercase tracking-widest">Chưa có lượt đánh giá nào.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reviews->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $reviews->links() }}
    </div>
    @endif
</div>
@endsection
