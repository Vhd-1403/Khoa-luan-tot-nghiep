@extends('admin.layouts.app')

@section('title', 'Danh mục sản phẩm')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Danh mục sản phẩm</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý các nhóm sản phẩm trong hệ thống cửa hàng.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-sm">
        <i class="fas fa-plus mr-2"></i> THÊM MỚI
    </a>
</div>

<!-- Filter Card -->
<div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 mb-8 border border-slate-200">
    <form action="{{ route('admin.categories.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 items-end">
        <div class="sm:col-span-2">
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Tìm kiếm</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                    <i class="fas fa-search text-xs"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nhập tên hoặc slug danh mục..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
            </div>
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Danh mục cha</label>
            <select name="parent_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                <option value="">Tất cả</option>
                @foreach($parents as $parent)
                    <option value="{{ $parent->id }}" @if(request('parent_id') == $parent->id) selected @endif>{{ $parent->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-slate-800 text-white font-bold py-2 rounded-lg hover:bg-slate-900 transition text-sm"> Lọc </button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-slate-100 text-slate-500 font-bold rounded-lg hover:bg-slate-200 transition text-sm">Hủy</a>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-6 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thông tin danh mục</th>
                    <th class="hidden lg:table-cell px-6 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Đường dẫn (Slug)</th>
                    <th class="hidden sm:table-cell px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Cấp độ / Cha</th>
                    <th class="hidden md:table-cell px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Vị trí</th>
                    <th class="px-4 md:px-6 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($categories as $category)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap">
                        <div class="text-[14px] font-bold text-slate-800 transition-colors group-hover:text-indigo-600">{{ $category->name }}</div>
                        <div class="text-[11px] text-slate-400 font-medium">
                            ID: #{{ $category->id }} 
                            <span class="lg:hidden ml-1">| <span class="font-mono">{{ $category->slug }}</span></span>
                        </div>
                        @if($category->parent)
                            <div class="sm:hidden mt-1 px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded text-[9px] font-bold border border-blue-100 inline-block uppercase italic">
                                Thuộc: {{ $category->parent->name }}
                            </div>
                        @endif
                    </td>
                    <td class="hidden lg:table-cell px-6 py-4 whitespace-nowrap">
                        <span class="text-[12px] font-mono text-slate-500 bg-slate-100 px-2 py-0.5 rounded">{{ $category->slug }}</span>
                    </td>
                    <td class="hidden sm:table-cell px-6 py-4 whitespace-nowrap text-center">
                        @if($category->parent)
                            <span class="px-2.5 py-1 bg-blue-50 text-blue-600 rounded-md text-[11px] font-bold border border-blue-100">{{ $category->parent->name }}</span>
                        @else
                            <span class="px-2.5 py-1 bg-slate-50 text-slate-400 rounded-md text-[11px] font-bold border border-slate-100">Gốc (Root)</span>
                        @endif
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 whitespace-nowrap text-center text-[13px] font-bold text-slate-500">
                        {{ $category->position }}
                    </td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100" title="Chỉnh sửa">
                                <i class="fas fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100" onclick="return confirm('Xóa danh mục này sẽ ảnh hưởng đến các sản phẩm liên quan. Bạn có chắc chắn?')" title="Xóa">
                                    <i class="fas fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-folder-open text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium">Không có dữ liệu danh mục hiển thị.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
    <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection
