@extends('admin.layouts.app')

@section('title', 'Thêm thuộc tính mới')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Thêm thuộc tính mới</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Định nghĩa các đặc tính mới cho sản phẩm (Màu sắc, kích cỡ...)</p>
    </div>
    <a href="{{ route('admin.attributes.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.attributes.store') }}" method="POST" class="p-4 md:p-8 space-y-4 md:space-y-6">
            @csrf
            
            <div class="space-y-2">
                <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Tên thuộc tính <span class="text-rose-500">*</span></label>
                <div class="relative group">
                    <i class="fas fa-tag absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-300" 
                        placeholder="Ví dụ: Màu sắc, Kích thước, Dung lượng...">
                </div>
                @error('name') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-10 py-2.5 bg-indigo-600 text-white font-bold rounded-xl text-sm hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all active:scale-[0.98] flex items-center gap-2">
                    <i class="fas fa-save text-xs"></i> LƯU THUỘC TÍNH
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
