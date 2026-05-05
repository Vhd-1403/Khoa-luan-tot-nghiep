@extends('admin.layouts.app')

@section('title', 'Chỉnh sửa thương hiệu')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Chỉnh sửa thương hiệu</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Cập nhật thông tin nhận diện cho đối tác: <span class="font-bold text-indigo-600">{{ $brand->name }}</span></p>
    </div>
    <a href="{{ route('admin.brands.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data" class="p-4 md:p-8 space-y-6 md:space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-6">
                    <!-- Tên thương hiệu -->
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Tên thương hiệu <span class="text-rose-500">*</span></label>
                        <div class="relative group">
                            <i class="fas fa-copyright absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                            <input type="text" name="name" value="{{ old('name', $brand->name) }}" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
                        </div>
                        @error('name') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Logo Upload -->
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Logo thương hiệu</label>
                        <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl border border-slate-200 border-dashed hover:border-indigo-400 transition-colors group">
                            <input type="file" name="logo" id="logo-input" accept="image/*" class="hidden" onchange="previewImage(this)">
                            <button type="button" onclick="document.getElementById('logo-input').click()" 
                                class="w-full py-2 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-600 hover:text-indigo-600 hover:border-indigo-200 transition-all shadow-sm">
                                <i class="fas fa-cloud-arrow-up mr-2"></i> THAY ĐỔI LOGO
                            </button>
                        </div>
                        <p class="text-[10px] text-slate-400 font-medium ml-1">JPG, PNG, SVG hoặc WebP.</p>
                        @error('logo') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Logo Preview -->
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 flex flex-col items-center justify-center space-y-4">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Xem trước Logo</span>
                     <div class="w-40 h-40 bg-white rounded-2xl border-2 border-dashed border-slate-200 shadow-sm flex items-center justify-center p-6 overflow-hidden relative group cursor-pointer" onclick="document.getElementById('logo-input').click()">
                        @if($brand->logo)
                            <img id="logo-preview" 
                                 src="{{ \Illuminate\Support\Str::startsWith($brand->logo, 'http') ? $brand->logo : asset('storage/' . $brand->logo) }}" 
                                 class="max-w-full max-h-full object-contain transition-transform duration-500 group-hover:scale-110">
                            <div id="logo-placeholder" class="hidden flex items-center justify-center text-slate-200">
                                <i class="fas fa-copyright text-5xl"></i>
                            </div>
                        @else
                            <div id="logo-placeholder" class="flex flex-col items-center justify-center text-slate-200 transition-all group-hover:scale-110">
                                <i class="fas fa-copyright text-5xl mb-2"></i>
                                <span class="text-[9px] font-bold uppercase tracking-widest text-slate-400">Chưa có logo</span>
                            </div>
                            <img id="logo-preview" src="" class="absolute inset-0 w-full h-full object-contain hidden p-4">
                        @endif
                        
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white pointer-events-none">
                            <i class="fas fa-camera text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end gap-3">
                <button type="reset" class="px-6 py-2.5 bg-slate-100 text-slate-500 font-bold rounded-xl text-sm hover:bg-slate-200 transition-colors">Khôi phục</button>
                <button type="submit" class="px-10 py-2.5 bg-indigo-600 text-white font-bold rounded-xl text-sm hover:bg-black shadow-lg shadow-indigo-100 transition-all active:scale-[0.98] flex items-center gap-2">
                    <i class="fas fa-check-circle text-xs"></i> XÁC NHẬN CẬP NHẬT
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
                const preview = document.getElementById('logo-preview');
                const placeholder = document.getElementById('logo-placeholder');
                
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
