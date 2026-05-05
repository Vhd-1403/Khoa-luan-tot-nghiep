@extends('admin.layouts.app')

@section('title', 'Quản lý banner quảng cáo')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Danh sách Banner</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý nội dung hình ảnh, slide và các chiến dịch quảng bá trang chủ.</p>
    </div>
    <a href="{{ route('admin.banners.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-sm">
        <i class="fas fa-plus mr-2"></i> THÊM BANNER
    </a>
</div>

<!-- Filter Card -->
<div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 mb-8 border border-slate-200">
    <form action="{{ route('admin.banners.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Tìm kiếm</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nhập tiêu đề banner..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Vị trí</label>
            <select name="position" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all cursor-pointer">
                <option value="">Tất cả vị trí</option>
                <option value="home_slider" {{ request('position') == 'home_slider' ? 'selected' : '' }}>Home Slider</option>
                <option value="sidebar" {{ request('position') == 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                <option value="middle_banner" {{ request('position') == 'middle_banner' ? 'selected' : '' }}>Middle Banner</option>
                <option value="footer_banner" {{ request('position') == 'footer_banner' ? 'selected' : '' }}>Footer Banner</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Trạng thái</label>
            <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all cursor-pointer">
                <option value="">Tất cả</option>
                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Hiển thị</option>
                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Đang ẩn</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-slate-800 text-white font-bold py-2 rounded-lg hover:bg-slate-900 transition text-sm"> Lọc </button>
            <a href="{{ route('admin.banners.index') }}" class="px-4 py-2 bg-slate-100 text-slate-500 font-bold rounded-lg hover:bg-slate-200 transition text-sm flex items-center justify-center">Hủy</a>
        </div>
    </form>
</div>

<!-- Banners Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Hình ảnh / Slide</th>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thông tin nội dung</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Vị trí</th>
                    <th class="hidden md:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Trạng thái</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($banners as $banner)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap">
                        <div class="h-12 w-24 md:h-20 md:w-40 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 shadow-sm relative group-hover:shadow-md transition duration-300">
                            <img src="{{ \Illuminate\Support\Str::startsWith($banner->image, 'http') ? $banner->image : asset('storage/' . $banner->image) }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                    </td>
                    <td class="px-4 md:px-8 py-4">
                        <div class="text-[13px] md:text-[14px] font-bold text-slate-800 group-hover:text-indigo-600 transition-colors leading-snug">{{ $banner->title }}</div>
                        <div class="text-[10px] md:text-[11px] text-slate-400 font-medium mt-1 md:mt-1.5 flex items-center gap-1.5 italic">
                            <i class="fas fa-link text-[9px] md:text-[10px]"></i> {{ Str::limit($banner->link, 30) }}
                        </div>
                        <div class="sm:hidden mt-2 flex gap-2">
                             <span class="px-2 py-0.5 bg-slate-100 text-slate-500 rounded text-[9px] font-bold border border-slate-200">{{ $banner->position }}</span>
                             @if($banner->status == 1)
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded text-[9px] font-bold border border-emerald-100 italic">Hiện</span>
                            @else
                                <span class="px-2 py-0.5 bg-slate-50 text-slate-400 rounded text-[9px] font-bold border border-slate-200 italic">Ẩn</span>
                            @endif
                        </div>
                        <div class="hidden sm:flex md:hidden mt-2">
                             @if($banner->status == 1)
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded text-[9px] font-bold border border-emerald-100 italic">Hiển thị</span>
                            @else
                                <span class="px-2 py-0.5 bg-slate-50 text-slate-400 rounded text-[9px] font-bold border border-slate-200 italic">Đã ẩn</span>
                            @endif
                        </div>
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4 text-center">
                        <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200 uppercase tracking-wider">
                            @if($banner->position == 1)
                                Slide Chính
                            @elseif($banner->position == 2)
                                Banner Phụ 1
                            @elseif($banner->position == 3)
                                Banner Phụ 2
                            @else
                                Vị trí #{{ $banner->position }}
                            @endif
                        </span>
                    </td>
                    <td class="hidden md:table-cell px-8 py-4 text-center">
                        @if($banner->status == 1)
                            <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-bold border border-emerald-100 italic uppercase">Hiển thị</span>
                        @else
                            <span class="px-3 py-1 bg-slate-100 text-slate-400 rounded-full text-[10px] font-bold border border-slate-200 italic uppercase">Đã ẩn</span>
                        @endif
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="w-9 h-9 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100" title="Sửa">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100" onclick="return confirm('Xác nhận xóa banner này?')" title="Xóa">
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
                            <i class="far fa-images text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium">Hiện tại chưa có banner nào được khởi tạo.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($banners->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $banners->links() }}
    </div>
    @endif
</div>
@endsection
