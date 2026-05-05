@extends('admin.layouts.app')

@section('title', 'Thêm sản phẩm mới')

@section('content')
<!-- Header standard -->
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-100">
            <i class="fas fa-plus text-xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Thêm sản phẩm mới</h1>
            <p class="text-[13px] text-slate-500 font-medium mt-1">Khởi tạo một mặt hàng mới vào hệ thống cửa hàng.</p>
        </div>
    </div>
    <div class="flex items-center gap-3 w-full sm:w-auto">
        <a href="{{ route('admin.products.index') }}" class="flex-1 sm:flex-none px-5 py-2.5 bg-white border border-slate-200 rounded-xl shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-all flex items-center justify-center gap-2">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<form id="product-form" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Cột Nội dung Chính (Trái - 8/12) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Card Thông tin cơ bản -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 md:p-10 space-y-8">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-1.5 h-6 bg-indigo-600 rounded-full"></div>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-[0.1em]">Thông tin chung</h2>
                    </div>

                    <!-- Tên sản phẩm -->
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Tên sản phẩm chính thức <span class="text-rose-500">*</span></label>
                        <div class="relative group">
                            <i class="fas fa-tag absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                            <input type="text" name="name" value="{{ old('name') }}" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-4 pl-12 pr-4 text-[15px] font-bold text-slate-800 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none" 
                                placeholder="VD: MacBook Pro M3 Max 2024">
                        </div>
                        @error('name') <p class="text-rose-500 text-[11px] font-semibold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tóm tắt & Mô tả -->
                    <div class="space-y-6 pt-2">
                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Mô tả ngắn (Summary) <span class="text-rose-500">*</span></label>
                            <div class="quill-modern-wrapper">
                                <div id="editor-summary" style="height: 120px;">{!! old('summary') !!}</div>
                            </div>
                            <textarea name="summary" class="hidden">{{ old('summary') }}</textarea>
                            @error('summary') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Thông tin chi tiết <span class="text-rose-500">*</span></label>
                            <div class="quill-modern-wrapper">
                                <div id="editor-description" style="min-height: 400px;">{!! old('description') !!}</div>
                            </div>
                            <textarea name="description" class="hidden">{{ old('description') }}</textarea>
                            @error('description') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Thông số kỹ thuật (Cấu trúc) -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 md:p-10 space-y-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-1.5 h-6 bg-blue-600 rounded-full"></div>
                            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-[0.1em]">Thông số kỹ thuật (Kẻ bảng)</h2>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full uppercase tracking-widest">Chọn từ Attributes</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        @foreach($attributes as $attr)
                        <div class="space-y-3 p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:border-blue-200 transition-all">
                            <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1 flex items-center gap-2">
                                <i class="fas fa-microchip text-blue-500"></i>
                                {{ $attr->name }}
                            </label>
                            <div class="relative">
                                <select name="technical_specs[]" class="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-[13px] font-bold text-slate-700 outline-none appearance-none focus:ring-4 focus:ring-blue-50 transition-all">
                                    <option value="">-- Không chọn --</option>
                                    @foreach($attr->values as $val)
                                    <option value="{{ $val->id }}" {{ in_array($val->id, old('technical_specs', [])) ? 'selected' : '' }}>
                                        {{ $val->value }}
                                    </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-[10px]"></i>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <!-- Card Thư viện ảnh -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/30 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Thư viện ảnh ban đầu</h2>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Mẹo: Chọn nhiều ảnh cùng lúc</span>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-4 mb-4" id="gallery-preview-container">
                        <div onclick="document.getElementById('gallery-input').click()" 
                            class="aspect-square rounded-2xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center gap-2 hover:border-indigo-400 hover:bg-slate-50 transition-all cursor-pointer group bg-slate-50/30">
                            <i class="fas fa-plus text-slate-300 group-hover:text-indigo-600 transition-colors"></i>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Thêm ảnh</span>
                            <input type="file" name="gallery[]" id="gallery-input" multiple accept="image/*" class="hidden" onchange="previewGallery(this)">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột Bên (Phải - 4/12) -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Card Hành động -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-8 space-y-6">
                    <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-2xl text-[13px] hover:bg-emerald-600 shadow-xl transition-all active:scale-[0.98] flex items-center justify-center gap-3 uppercase tracking-[0.2em]">
                        <i class="fas fa-plus-circle mr-1"></i> KHỞI TẠO SẢN PHẨM
                    </button>

                    <div class="pt-6 border-t border-slate-100 space-y-4">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 block">Trạng thái hiển thị</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="relative flex items-center justify-center p-3 rounded-xl border border-slate-100 cursor-pointer bg-slate-50/50 hover:bg-white has-[:checked]:bg-indigo-50 has-[:checked]:border-indigo-200 group transition-all">
                                <input type="radio" name="status" value="1" 
                                    {{ old('status', $product->status ?? 1) == 1 ? 'checked' : '' }} 
                                    class="hidden">
                                <span class="text-[11px] font-extrabold text-slate-400 group-has-[:checked]:text-indigo-600 uppercase">Công khai</span>
                            </label>

                            <label class="relative flex items-center justify-center p-3 rounded-xl border border-slate-100 cursor-pointer bg-slate-50/50 hover:bg-white has-[:checked]:bg-rose-50 has-[:checked]:border-rose-200 group transition-all">
                                <input type="radio" name="status" value="0" 
                                    {{ old('status', $product->status ?? 1) == 0 ? 'checked' : '' }} 
                                    class="hidden">
                                <span class="text-[11px] font-extrabold text-slate-400 group-has-[:checked]:text-rose-600 uppercase">Tạm ẩn</span>
                            </label>
                        </div>
                        @error('status')
                            <p class="text-xs text-rose-500 mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="pt-6 border-t border-slate-100 space-y-4 text-center">
                        <p class="text-[12px] text-slate-400 italic font-medium leading-relaxed">Sau khi tạo, hệ thống sẽ chuyển đến trang để bạn cấu hình <span class="text-indigo-600 font-bold uppercase">Biến thể (Variants)</span>.</p>
                    </div>
                </div>
            </div>

            <!-- Card Phân loại -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/30 flex items-center gap-3">
                    <div class="w-1.5 h-6 bg-amber-500 rounded-full"></div>
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Phân loại</h3>
                </div>
                <div class="p-8 space-y-6">
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Danh mục sản phẩm <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none appearance-none focus:ring-4 focus:ring-indigo-100 transition-all">
                                <option value="">-- CHỌN DANH MỤC --</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                        @error('category_id') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Thương hiệu <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <select name="brand_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none appearance-none focus:ring-4 focus:ring-indigo-100 transition-all">
                                <option value="">-- CHỌN THƯƠNG HIỆU --</option>
                                @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                        @error('brand_id') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Card Ảnh đại diện -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/30 flex items-center gap-3">
                    <div class="w-1.5 h-6 bg-rose-500 rounded-full"></div>
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Ảnh Thumbnail</h3>
                </div>
                <div class="p-8">
                    <div class="aspect-square rounded-3xl bg-slate-50 border-2 border-dashed border-slate-200 overflow-hidden relative group cursor-pointer" onclick="document.getElementById('thumbnail-input').click()">
                        <div id="thumbnail-placeholder" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-slate-300 transition-all group-hover:scale-110">
                            <div class="w-20 h-20 rounded-full bg-white shadow-sm flex items-center justify-center mb-4 border border-slate-100">
                                <i class="fas fa-image text-3xl text-slate-200"></i>
                            </div>
                            <span class="text-[11px] font-bold uppercase tracking-[0.3em] text-slate-400">CHỌN ẢNH ĐẠI DIỆN</span>
                        </div>
                        <img id="thumbnail-preview" src="" class="absolute inset-0 w-full h-full object-cover hidden">
                        <div id="thumbnail-overlay" class="absolute inset-0 bg-slate-900/50 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-white hidden backdrop-blur-[2px]">
                            <i class="fas fa-sync text-2xl mb-1"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest">Thay đổi</span>
                        </div>
                    </div>
                    <input type="file" name="thumbnail" id="thumbnail-input" accept="image/*" class="hidden" onchange="previewThumbnail(this)">
                    @error('thumbnail') <p class="text-rose-500 text-[10px] font-black uppercase tracking-widest mt-2 block text-center">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    // Quill configs
    var quillSummary = new Quill('#editor-summary', {
        theme: 'snow',
        placeholder: 'Sơ lược về sản phẩm...',
        modules: { toolbar: [['bold', 'italic', 'underline'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link']] }
    });

    var quillDescription = new Quill('#editor-description', {
        theme: 'snow',
        placeholder: 'Nội dung chi tiết...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link', 'image', 'clean']
            ]
        }
    });

    document.getElementById('product-form').onsubmit = function() {
        document.querySelector('textarea[name="summary"]').value = quillSummary.root.innerHTML;
        document.querySelector('textarea[name="description"]').value = quillDescription.root.innerHTML;
    };

    function previewThumbnail(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('thumbnail-preview');
                const placeholder = document.getElementById('thumbnail-placeholder');
                const overlay = document.getElementById('thumbnail-overlay');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                overlay.classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewGallery(input) {
        const container = document.getElementById('gallery-preview-container');
        // Keep the "Add" button
        const addButton = container.querySelector('div:first-child');
        container.innerHTML = '';
        container.appendChild(addButton);
        
        if (input.files) {
            [...input.files].forEach(file => {
                var reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'aspect-square rounded-2xl bg-slate-50 border border-slate-100 overflow-hidden shadow-sm';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    container.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        }
    }
</script>
<style>
    .ql-toolbar.ql-snow { border: none !important; border-bottom: 2px solid #f8fafc !important; padding: 12px 15px !important; background: #fdfdfd; border-radius: 12px 12px 0 0; }
    .ql-container.ql-snow { border: none !important; }
    .ql-editor { font-family: 'Inter', sans-serif; font-size: 14px; line-height: 1.8; color: #334155; padding: 25px !important; }
    .quill-modern-wrapper { border-radius: 20px; overflow: hidden; border: 2px solid #f1f5f9; transition: all 0.2s ease; background: #fff; }
    .quill-modern-wrapper:focus-within { border-color: #6366f1; box-shadow: 0 0 0 5px rgba(99, 102, 241, 0.05); }
    .ql-editor.ql-blank::before { color: #cbd5e1; font-style: normal; font-weight: 500; }
</style>
@endpush
@endsection
