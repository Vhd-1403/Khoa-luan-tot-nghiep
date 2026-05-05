@extends('admin.layouts.app')

@section('title', 'Thêm banner mới')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Thêm banner mới</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Khởi tạo hình ảnh quảng bá và các chiến dịch Marketing trên Website.</p>
    </div>
    <a href="{{ route('admin.banners.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="p-4 md:p-8 space-y-4 md:space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10">
                <div class="space-y-6">
                    <!-- Tiêu đề -->
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Tiêu đề Banner <span class="text-rose-500">*</span></label>
                        <div class="relative group">
                            <i class="fas fa-tag absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                            <input type="text" name="title" value="{{ old('title') }}" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-400" 
                                placeholder="VD: Khuyến mãi mùa hè 2026">
                        </div>
                        @error('title') <p class="text-rose-500 text-[11px] font-semibold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Image Upload -->
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Hình ảnh Banner <span class="text-rose-500">*</span></label>
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-full aspect-video rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden relative shadow-inner group transition-all hover:bg-slate-100/50">
                                <div id="image-placeholder" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-slate-300 pointer-events-none">
                                    <div class="w-16 h-16 rounded-full bg-white shadow-sm flex items-center justify-center mb-4 transition-transform group-hover:scale-110">
                                        <i class="fas fa-rectangle-ad text-3xl text-slate-200"></i>
                                    </div>
                                    <span class="text-[11px] font-bold uppercase tracking-[0.3em] text-slate-400">Chọn ảnh banner quảng cáo</span>
                                </div>
                                <img id="image-preview" src="" class="absolute inset-0 w-full h-full object-cover cursor-pointer hidden transition-transform group-hover:scale-105" onclick="document.getElementById('image-input').click()">
                                <!-- Overlay -->
                                <div id="image-overlay" class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-white hidden pointer-events-none">
                                    <i class="fas fa-sync text-2xl mb-2"></i>
                                    <span class="text-[11px] font-bold uppercase tracking-widest text-center px-4">Thay đổi ảnh banner</span>
                                </div>
                            </div>
                            <input type="file" name="image" id="image-input" accept="image/*" class="hidden" required onchange="previewImage(this)">
                            <button type="button" onclick="document.getElementById('image-input').click()" class="w-full py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors uppercase tracking-widest border-dashed">
                                <i class="fas fa-cloud-arrow-up mr-2"></i> Tải ảnh lên từ máy
                            </button>
                        </div>
                        @error('image_path') <p class="text-rose-500 text-[11px] font-semibold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Link -->
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Liên kết trang đích (Link)</label>
                        <div class="relative group">
                            <i class="fas fa-link absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                            <input type="text" name="link" value="{{ old('link') }}" 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-400" 
                                placeholder="/collections/san-pham-moi">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Vị trí hiển thị -->
                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Vị trí hiển thị <span class="text-rose-500">*</span></label>
                            <select name="position" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-indigo-600 focus:ring-4 focus:ring-indigo-100 outline-none cursor-pointer">
                                <option value="1" {{ old('position') == 1 ? 'selected' : '' }}>SLIDE CHÍNH (TRANG CHỦ)</option>
                                <option value="2" {{ old('position') == 2 ? 'selected' : '' }}>BANNER PHỤ 1 (CẠNH SLIDE)</option>
                                <option value="3" {{ old('position') == 3 ? 'selected' : '' }}>BANNER PHỤ 2 (CẠNH SLIDE)</option>
                            </select>
                            <p class="text-[10px] text-slate-400 mt-1 ml-1 leading-relaxed italic">* Vị trí 2 & 3 chỉ nên có 1 ảnh duy nhất.</p>
                        </div>
                        <!-- Trạng thái -->
                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Trạng thái</label>
                            <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-100 outline-none cursor-pointer">
                                <option value="1">HIỂN THỊ (LIVE)</option>
                                <option value="0">TẠM ẨN (DRAFT)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-10 py-3 bg-slate-900 text-white font-bold rounded-xl text-sm hover:bg-black shadow-lg shadow-slate-200 transition-all active:scale-[0.98] flex items-center gap-2 uppercase tracking-widest">
                    <i class="fas fa-rocket text-xs text-indigo-400"></i> TRIỂN KHAI BANNER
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
                document.getElementById('image-preview').src = e.target.result;
                document.getElementById('image-preview').classList.remove('hidden');
                document.getElementById('image-placeholder').classList.add('hidden');
                document.getElementById('image-overlay').classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
