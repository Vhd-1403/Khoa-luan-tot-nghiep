@extends('admin.layouts.app')

@section('title', 'Cấu hình thuộc tính')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Cấu hình thuộc tính</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Thiết lập các giá trị thành phần cho thuộc tính: <span class="font-bold text-indigo-600">{{ $attribute->name }}</span></p>
    </div>
    <a href="{{ route('admin.attributes.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
    <!-- Cập nhật tên thuộc tính -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 md:p-8 h-fit">
        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-tight mb-6 flex items-center gap-3">
            <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span>
            Thông tin cơ bản
        </h2>
        <form action="{{ route('admin.attributes.update', $attribute) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="space-y-2">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Tên thuộc tính <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $attribute->name) }}" required 
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
                @error('name') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="px-6 py-2.5 bg-slate-800 text-white font-bold rounded-xl text-xs hover:bg-slate-900 transition shadow-md active:scale-95 uppercase tracking-wider">Cập nhật tên</button>
        </form>
    </div>

    <!-- Quản lý các giá trị -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-4 md:px-8 py-5 border-b border-slate-100 flex items-center gap-3 bg-slate-50/30">
            <span class="w-1.5 h-6 bg-emerald-500 rounded-full"></span>
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Danh sách giá trị</h2>
        </div>
        
        <div class="p-4 md:p-8">
            <form action="{{ route('admin.attributes.values.store', $attribute) }}" method="POST" class="mb-8 flex flex-col sm:flex-row gap-3">
                @csrf
                <div class="relative flex-1 group">
                    <i class="fas fa-plus-circle absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500 transition-colors"></i>
                    <input type="text" name="value" value="{{ old('value') }}" placeholder="Thêm giá trị mới (VD: Đỏ, Xanh, XL...)" class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition-all outline-none" required>
                    @error('value') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-xl font-bold text-xs hover:bg-emerald-700 transition shadow-md shadow-emerald-100">THÊM</button>
            </form>

            <div class="border border-slate-100 rounded-xl overflow-hidden">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Giá trị</th>
                            <th class="px-6 py-3 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Xóa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($attribute->values as $val)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-4 text-[13px] font-bold text-slate-700">{{ $val->value }}</td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.attribute_values.destroy', $val) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100" onclick="return confirm('Xóa giá trị này?')">
                                        <i class="fas fa-minus text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="px-6 py-12 text-center text-[12px] font-medium text-slate-400 italic">Chưa có giá trị nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
