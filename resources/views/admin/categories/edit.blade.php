@extends('admin.layouts.app')

@section('title', 'Chỉnh sửa danh mục')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Chỉnh sửa danh mục</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Cập nhật thông tin cho danh mục: <span class="font-bold text-indigo-600">{{ $category->name }}</span></p>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="p-4 md:p-8 space-y-4 md:space-y-8">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Tên danh mục -->
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Tên danh mục <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required 
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-300">
                    @error('name') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Danh mục cha -->
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Danh mục cha</label>
                        <select name="parent_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none appearance-none">
                            <option value="">-- KHÔNG CÓ (DANH MỤC GỐC) --</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}" {{ $category->parent_id == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Vị trí -->
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Vị trí hiển thị</label>
                        <input type="number" name="position" value="{{ old('position', $category->position) }}" 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end gap-3">
                <button type="reset" class="px-6 py-2.5 bg-slate-100 text-slate-500 font-bold rounded-xl text-sm hover:bg-slate-200 transition-colors">Khôi phục</button>
                <button type="submit" class="px-10 py-2.5 bg-slate-900 text-white font-bold rounded-xl text-sm hover:bg-black shadow-lg shadow-slate-100 transition-all active:scale-[0.98]">
                    CẬP NHẬT DANH MỤC
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
