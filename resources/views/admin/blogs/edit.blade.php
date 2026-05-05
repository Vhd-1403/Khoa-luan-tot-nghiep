@extends('admin.layouts.app')

@section('title', 'Hiệu chỉnh bài viết: ' . $blog->title)

@section('content')
<!-- Header tiêu chuẩn -->
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Chỉnh sửa tin tức</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Cập nhật nội dung cho bài viết: <span class="text-indigo-600 font-bold">#{{ $blog->id }}</span>.</p>
    </div>
    <a href="{{ route('admin.blogs.index') }}" class="w-full sm:w-auto px-4 py-2.5 bg-white border border-slate-200 rounded-xl shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-7xl mx-auto">
    <form id="blog-form" action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">
            
            <!-- Cột nội dung chính (Trái - 8/12) -->
            <div class="lg:col-span-8 space-y-6 md:space-y-8">
                <!-- Card nội dung bài viết -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/30 flex items-center gap-3">
                        <div class="w-1.5 h-6 bg-indigo-600 rounded-full"></div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Nội dung bài cập nhật</h3>
                    </div>
                    <div class="p-8 space-y-8">
                        <!-- Tiêu đề -->
                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Tiêu đề bài viết <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $blog->title) }}" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-100 placeholder-slate-300 transition-all outline-none" 
                                placeholder="Nhập tiêu đề mới cho bài báo...">
                            @error('title') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Tóm tắt -->
                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Mô tả ngắn (Dẫn nhập) <span class="text-rose-500">*</span></label>
                            <div class="quill-modern-wrapper">
                                <div id="editor-summary" style="height: 120px;">{!! old('summary', $blog->summary) !!}</div>
                            </div>
                            <textarea name="summary" class="hidden">{{ old('summary', $blog->summary) }}</textarea>
                            @error('summary') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Nội dung chính -->
                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Nội dung chi tiết bài viết <span class="text-rose-500">*</span></label>
                            <div class="quill-modern-wrapper">
                                <div id="editor-content" style="min-height: 500px;">{!! old('content', $blog->content) !!}</div>
                            </div>
                            <textarea name="content" class="hidden">{{ old('content', $blog->content) }}</textarea>
                            @error('content') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cột phụ (Phải - 4/12) -->
            <div class="lg:col-span-4 space-y-6 md:space-y-8">
                <!-- Card Hành động -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="p-8 space-y-4">
                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl text-sm hover:bg-slate-900 shadow-xl shadow-indigo-100 transition-all active:scale-[0.98] flex items-center justify-center gap-2 uppercase tracking-widest">
                            <i class="fas fa-check-circle mr-1"></i> XÁC NHẬN CẬP NHẬT
                        </button>
                    </div>
                </div>

                <!-- Card Phân loại & Trạng thái -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/30 flex items-center gap-3">
                        <div class="w-1.5 h-6 bg-amber-500 rounded-full"></div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Thiết lập bài viết</h3>
                    </div>
                    <div class="p-8 space-y-6">
                        <!-- Tags -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Tags <span class="text-rose-500">*</span></label>
                            <input type="text" name="tags" value="{{ old('tags', $blog->tags) }}" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-100 outline-none transition-all" 
                                placeholder="VD: Khuyến mãi, Tin công nghệ...">
                            @error('tags') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Trạng thái -->
                        <div class="space-y-3">
                            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 block border-b border-slate-50 pb-2">Trạng thái xuất bản</label>
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="status" value="1" {{ $blog->status == 1 ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300">
                                    <span class="text-sm font-bold text-slate-600 group-hover:text-indigo-600 transition-colors">Công khai</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="status" value="0" {{ $blog->status == 0 ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300">
                                    <span class="text-sm font-bold text-slate-600 group-hover:text-rose-500 transition-colors">Bản nháp</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Ảnh đại diện -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/30 flex items-center gap-3">
                        <div class="w-1.5 h-6 bg-rose-500 rounded-full"></div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Ảnh bìa hiện tại</h3>
                    </div>
                    <div class="p-8 space-y-6">
                        <div class="aspect-[16/10] rounded-2xl bg-white border-2 border-dashed border-slate-200 overflow-hidden relative group cursor-pointer" onclick="document.getElementById('thumbnail-input').click()">
                            @if($blog->thumbnail)
                                <img id="thumbnail-preview" src="{{ asset('storage/' . $blog->thumbnail) }}" class="w-full h-full object-cover transition-transform group-hover:scale-105">
                                <div id="thumbnail-placeholder" class="hidden absolute inset-0 flex flex-col items-center justify-center p-6 text-slate-300">
                                    <i class="fas fa-image text-3xl mb-2"></i>
                                    <span class="text-[10px] font-bold uppercase tracking-widest">Chọn ảnh</span>
                                </div>
                            @else
                                <div id="thumbnail-placeholder" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-slate-300 transition-all group-hover:scale-110">
                                    <div class="w-20 h-20 rounded-full bg-white shadow-sm flex items-center justify-center mb-4 border border-slate-100">
                                        <i class="fas fa-mountain-sun text-4xl text-slate-200"></i>
                                    </div>
                                    <span class="text-[11px] font-bold uppercase tracking-[0.3em] text-slate-400">Chưa có ảnh bìa</span>
                                </div>
                                <img id="thumbnail-preview" src="" class="absolute inset-0 w-full h-full object-cover hidden">
                            @endif

                            <!-- Overlay -->
                            <div id="thumbnail-overlay" class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-white pointer-events-none">
                                <i class="fas fa-camera text-2xl mb-1"></i>
                                <span class="text-[11px] font-bold uppercase tracking-widest">Thay đổi ảnh đại diện</span>
                            </div>
                        </div>
                        <input type="file" name="thumbnail" id="thumbnail-input" accept="image/*" class="hidden" onchange="previewThumbnail(this)">
                        @error('thumbnail') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    var quillSummary = new Quill('#editor-summary', {
        theme: 'snow',
        placeholder: 'Sơ lược về bài viết...',
        modules: { toolbar: [['bold', 'italic', 'underline'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link']] }
    });

    var quillContent = new Quill('#editor-content', {
        theme: 'snow',
        placeholder: 'Nội dung chi tiết bài giới thiệu...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link', 'image', 'video', 'blockquote', 'code-block'],
                ['clean']
            ]
        }
    });

    document.getElementById('blog-form').onsubmit = function() {
        document.querySelector('textarea[name="summary"]').value = quillSummary.root.innerHTML;
        document.querySelector('textarea[name="content"]').value = quillContent.root.innerHTML;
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
                if (placeholder) placeholder.classList.add('hidden');
                if (overlay) overlay.classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<style>
    /* Quill Modern Theme for Card Layout */
    .quill-modern-wrapper { border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; transition: all 0.2s ease; background: #fafafa; }
    .quill-modern-wrapper:focus-within { border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.05); background: #fff; }
    .ql-toolbar.ql-snow { border: none !important; border-bottom: 1px solid #f1f5f9 !important; padding: 10px 15px !important; background: #fdfdfd; }
    .ql-container.ql-snow { border: none !important; }
    .ql-editor { font-family: 'Inter', sans-serif; font-size: 14px; line-height: 1.6; color: #334155; padding: 20px !important; }
</style>
@endpush
@endsection
