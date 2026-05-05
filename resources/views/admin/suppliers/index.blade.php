@extends('admin.layouts.app')

@section('title', 'Quản lý đối tác cung ứng')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Đối tác cung ứng</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý danh sách nhà cung cấp, thông tin liên hệ và lịch sử nhập hàng.</p>
    </div>
    <a href="{{ route('admin.suppliers.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-sm uppercase tracking-wider">
        <i class="fas fa-plus mr-2"></i> Thêm đối tác
    </a>
</div>

<!-- Suppliers Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thông tin nhà cung cấp</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Đầu mối liên hệ</th>
                    <th class="hidden md:table-cell px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Địa chỉ trụ sở</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($suppliers as $supplier)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 md:w-12 md:h-12 flex items-center justify-center bg-slate-50 text-slate-400 rounded-xl border border-slate-100 mr-3 md:border-slate-100 md:mr-4 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors">
                                 <i class="fas fa-building text-sm md:text-lg"></i>
                            </div>
                            <div>
                                <div class="text-[13px] md:text-[14px] font-bold text-slate-800 leading-snug uppercase tracking-tight">{{ $supplier->name }}</div>
                                <div class="text-[9px] md:text-[11px] text-slate-400 font-bold mt-0.5 tracking-wider uppercase">SUP-ID: #{{ $supplier->id }}</div>
                                <div class="sm:hidden mt-1.5 space-y-0.5">
                                    <div class="text-[10px] text-slate-600 font-bold flex items-center gap-1.5">
                                        <i class="fas fa-phone text-[8px] text-indigo-400"></i> {{ $supplier->phone }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-medium truncate max-w-[150px]">
                                        {{ $supplier->address }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4 whitespace-nowrap">
                        <div class="space-y-1">
                            <div class="text-[13px] font-bold text-slate-700 flex items-center gap-2">
                                <i class="fas fa-phone text-[10px] text-indigo-400"></i> {{ $supplier->phone }}
                            </div>
                            <div class="text-[11px] text-slate-400 font-medium italic flex items-center gap-2 lowercase">
                                <i class="fas fa-envelope text-[10px] text-slate-300"></i> {{ $supplier->email }}
                            </div>
                        </div>
                    </td>
                    <td class="hidden md:table-cell px-8 py-4">
                        <div class="flex items-start text-slate-500 text-[13px] font-medium leading-relaxed">
                            <i class="fas fa-location-dot mt-1 mr-2 text-rose-300 text-[11px]"></i>
                            <span class="max-w-xs line-clamp-2 italic">{{ $supplier->address }}</span>
                        </div>
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100 shadow-sm" title="Chỉnh sửa">
                                <i class="fas fa-pen-to-square text-[13px] md:text-[15px]"></i>
                            </a>
                            <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100 shadow-sm" onclick="return confirm('Cảnh báo: Việc xóa nhà cung cấp sẽ ảnh hưởng đến dữ liệu lịch sử. Bạn có chắc muốn thực hiện?')" title="Xóa bỏ">
                                    <i class="fas fa-trash-can text-[13px] md:text-[15px]"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-8 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-boxes-packing text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium uppercase tracking-widest">Danh sách đối tác hiện đang trống.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($suppliers->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $suppliers->links() }}
    </div>
    @endif
</div>
@endsection
