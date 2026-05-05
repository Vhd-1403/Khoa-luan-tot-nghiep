@extends('admin.layouts.app')

@section('title', 'Quản lý bài viết blog')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Danh sách bài viết</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý nội dung tin tức, hướng dẫn và kiến thức chia sẻ.</p>
    </div>
    <a href="{{ route('admin.blogs.create') }}" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center justify-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-[12px] md:text-sm uppercase tracking-wider">
        <i class="fas fa-feather mr-2"></i> VIẾT BÀI MỚI
    </a>
</div>

<!-- Filter Card -->
<div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 mb-8 border border-slate-200">
    <form action="{{ route('admin.blogs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Tìm kiếm</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tiêu đề, tóm tắt..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Trạng thái</label>
            <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all cursor-pointer">
                <option value="">Tất cả</option>
                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Xuất bản</option>
                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Bản nháp</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-slate-800 text-white font-bold py-2 rounded-lg hover:bg-slate-900 transition text-sm"> Lọc </button>
            <a href="{{ route('admin.blogs.index') }}" class="px-4 py-2 bg-slate-100 text-slate-500 font-bold rounded-lg hover:bg-slate-200 transition text-sm flex items-center justify-center">Hủy</a>
        </div>
    </form>
</div>

<!-- Blog Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thông tin</th>
                    <th class="hidden md:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tác giả</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Ngày đăng</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($blogs as $blog)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-16 md:h-14 md:w-20 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 shadow-sm shrink-0">
                                @if($blog->thumbnail)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($blog->thumbnail, 'http') ? $blog->thumbnail : asset('storage/' . $blog->thumbnail) }}" class="h-full w-full object-cover">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-slate-300">
                                        <i class="fas fa-image text-lg"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="text-[13px] md:text-[14px] font-bold text-slate-800 line-clamp-2 max-w-sm leading-snug">{{ $blog->title }}</div>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1">
                                    <span class="bg-slate-50 px-1.5 py-0.5 rounded border border-slate-100 text-[9px] text-slate-400 font-bold uppercase">Slug: {{ $blog->slug }}</span>
                                    <span class="md:hidden text-[9px] text-indigo-500 font-bold uppercase"><i class="fas fa-user mr-1"></i> {{ $blog->author->name ?? 'Admin' }}</span>
                                    <span class="sm:hidden text-[9px] text-slate-400 font-bold uppercase"><i class="fas fa-calendar mr-1"></i> {{ $blog->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden md:table-cell px-8 py-4 whitespace-nowrap text-center">
                        <div class="inline-flex items-center px-2.5 py-1 bg-slate-50 text-slate-600 rounded-lg text-[11px] font-bold border border-slate-100 uppercase">
                            <i class="fas fa-user-circle mr-1.5 text-slate-400"></i> {{ $blog->author->name ?? 'Admin' }}
                        </div>
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4 whitespace-nowrap text-center text-[12px] text-slate-500 font-semibold uppercase">
                        {{ $blog->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="w-9 h-9 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100" title="Sửa">
                                <i class="fas fa-pen-nib text-xs"></i>
                            </a>
                            <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100" onclick="return confirm('Bạn có chắc muốn xóa bài viết này?')" title="Xóa">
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
                            <i class="fas fa-newspaper text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium">Hiện tại chưa có bài viết blog nào.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($blogs->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $blogs->links() }}
    </div>
    @endif
</div>
@endsection
