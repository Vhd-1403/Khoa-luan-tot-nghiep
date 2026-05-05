@extends('admin.layouts.app')

@section('title', 'Thêm thương hiệu mới')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Thêm thương hiệu mới</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Khai báo đối tác và nhãn hàng mới vào hệ thống quản lý.</p>
    </div>
    <a href="{{ route('admin.brands.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" class="p-4 md:p-8 space-y-6 md:space-y-8">
            @csrf
            
            <div class="space-y-6">
                <!-- Tên thương hiệu -->
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Tên thương hiệu <span class="text-rose-500">*</span></label>
                    <div class="relative group">
                        <i class="fas fa-copyright absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-300" 
                            placeholder="Ví dụ: Apple, Samsung, Sony, LG...">
                    </div>
                    @error('name') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Logo Upload -->
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Logo thương hiệu</label>
                    <div class="flex items-center gap-6 p-4 bg-slate-50 rounded-2xl border border-slate-200 border-dashed hover:border-indigo-400 transition-colors group">
                        <div class="w-20 h-20 rounded-xl bg-white border-2 border-dashed border-slate-200 flex items-center justify-center overflow-hidden shrink-0 shadow-sm relative group cursor-pointer" onclick="document.getElementById('logo-input').click()">
                            <div id="logo-placeholder" class="flex items-center justify-center text-slate-200">
                                <i class="fas fa-copyright text-3xl"></i>
                            </div>
                            <img id="logo-preview" src="" class="absolute inset-0 w-full h-full object-contain hidden border border-slate-100 p-1">
                        </div>
                        <div class="flex-1 space-y-2">
                            <input type="file" name="logo" id="logo-input" accept="image/*" class="hidden" onchange="previewImage(this)">
                            <button type="button" onclick="document.getElementById('logo-input').click()" 
                                class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-600 hover:text-indigo-600 hover:border-indigo-200 transition-all shadow-sm">
                                <i class="fas fa-cloud-arrow-up mr-2"></i> CHỌN ẢNH TỪ MÁY
                            </button>
                            <p class="text-[10px] text-slate-400 font-medium">PNG, SVG hoặc WebP (Khuyên dùng nền trong suốt).</p>
                        </div>
                    </div>
                    @error('logo') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-10 py-3 bg-indigo-600 text-white font-bold rounded-xl text-sm hover:bg-black shadow-lg shadow-indigo-100 transition-all active:scale-[0.98] flex items-center gap-2">
                    <i class="fas fa-save text-xs"></i> LƯU THƯƠNG HIỆU
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('logo-preview').src = e.target.result;
                document.getElementById('logo-preview').classList.remove('hidden');
                document.getElementById('logo-placeholder').classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
