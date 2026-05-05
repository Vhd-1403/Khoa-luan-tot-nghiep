@extends('admin.layouts.app')

@section('title', 'Thuộc tính sản phẩm')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Thuộc tính sản phẩm</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý các đặc tính biến thể như Kích thước, Màu sắc, Chất liệu...</p>
    </div>
    <a href="{{ route('admin.attributes.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-sm">
        <i class="fas fa-plus mr-2"></i> THÊM THUỘC TÍNH
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-6 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tên thuộc tính</th>
                    <th class="hidden sm:table-cell px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Số lượng giá trị</th>
                    <th class="px-4 md:px-6 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($attributes as $attribute)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 md:w-9 md:h-9 flex items-center justify-center bg-slate-100 text-slate-400 rounded-lg group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors border border-slate-200">
                                <i class="fas fa-tags text-xs md:text-sm"></i>
                            </div>
                            <div>
                                <div class="text-[13px] md:text-[14px] font-bold text-slate-800">{{ $attribute->name }}</div>
                                <div class="sm:hidden text-[10px] text-slate-400 font-bold mt-0.5">{{ $attribute->values_count }} giá trị</div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden sm:table-cell px-6 py-4 text-center">
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-[11px] font-bold border border-slate-200">
                            {{ $attribute->values_count }} giá trị
                        </span>
                    </td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.attributes.edit', $attribute) }}" class="flex items-center gap-2 bg-indigo-50 text-indigo-600 font-bold py-1.5 md:py-2 px-3 md:px-4 rounded-lg hover:bg-indigo-600 hover:text-white transition duration-200 text-[10px] md:text-[11px] border border-indigo-100" title="Cấu hình giá trị">
                                <i class="fas fa-sliders text-xs"></i> <span class="hidden md:inline">THIẾT LẬP GIÁ TRỊ</span> <span class="md:hidden">CẤU HÌNH</span>
                            </a>
                            <form action="{{ route('admin.attributes.destroy', $attribute) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 md:w-9 md:h-9 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100" onclick="return confirm('Xóa thuộc tính này sẽ xóa toàn bộ các giá trị con liên quan. Bạn có chắc chắn?')" title="Xóa">
                                    <i class="fas fa-trash-can text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-shapes text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium">Chưa có thuộc tính nào được khởi tạo.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($attributes->hasPages())
    <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $attributes->links() }}
    </div>
    @endif
</div>
@endsection
