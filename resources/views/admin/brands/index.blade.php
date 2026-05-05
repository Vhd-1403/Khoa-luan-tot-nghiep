@extends('admin.layouts.app')

@section('title', 'Quản lý thương hiệu')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Danh sách thương hiệu</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý các đối tác cung cấp và nhãn hàng trong hệ thống.</p>
    </div>
    <a href="{{ route('admin.brands.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-sm">
        <i class="fas fa-plus mr-2"></i> THÊM THƯƠNG HIỆU
    </a>
</div>

<!-- Search Bar -->
<div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 mb-8 border border-slate-200">
    <form action="{{ route('admin.brands.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
        <div class="relative flex-1 group">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm tên thương hiệu..." class="w-full pl-11 pr-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 sm:flex-none bg-slate-800 text-white font-bold py-2.5 px-8 rounded-xl hover:bg-slate-900 transition text-sm">
                TÌM KIẾM
            </button>
            @if(request('search'))
                <a href="{{ route('admin.brands.index') }}" class="bg-slate-100 text-slate-500 font-bold py-2.5 px-6 rounded-xl hover:bg-slate-200 transition text-sm flex items-center justify-center">
                    HỦY
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Brands Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Đại diện / Logo</th>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tên thương hiệu</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Đường dẫn (Slug)</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($brands as $brand)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap">
                        <div class="h-10 w-16 md:h-12 md:w-20 flex items-center justify-center bg-slate-50 rounded-xl border border-slate-100 p-2 overflow-hidden shadow-sm">
                            @if($brand->logo)
                                <img src="{{ \Illuminate\Support\Str::startsWith($brand->logo, 'http') ? $brand->logo : asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="h-full w-full object-contain">
                            @else
                                <span class="text-[9px] text-slate-300 font-bold uppercase text-center leading-none">NO LOGO</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap">
                        <div class="text-[14px] font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $brand->name }}</div>
                        <div class="sm:hidden text-[10px] text-slate-400 font-mono mt-0.5">{{ $brand->slug }}</div>
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4 whitespace-nowrap">
                        <code class="text-[11px] bg-slate-50 text-slate-500 px-2 py-0.5 rounded border border-slate-200">brands/{{ $brand->slug }}</code>
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.brands.edit', $brand) }}" class="w-9 h-9 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100" title="Sửa">
                                <i class="fas fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100" onclick="return confirm('Xác nhận xóa thương hiệu này?')" title="Xóa">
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
                            <i class="fas fa-copyright text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium">Chưa có thương hiệu nào được đăng ký.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($brands->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $brands->links() }}
    </div>
    @endif
</div>
@endsection
