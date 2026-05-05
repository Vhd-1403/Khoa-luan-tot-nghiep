@extends('admin.layouts.app')

@section('title', 'Cấu hình hệ thống')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Cấu hình hệ thống</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Thiết lập các tham số vận hành, thông tin liên hệ và định danh thương hiệu.</p>
    </div>
</div>

<div class="max-w-4xl">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-6 md:p-10 space-y-12">
                
                <!-- Branding & Identity -->
                <section>
                    <div class="flex items-center mb-8 gap-3">
                        <div class="w-1.5 h-6 bg-indigo-600 rounded-full"></div>
                        <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Định danh thương hiệu</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                        <!-- Logo & Favicon upload -->
                        <div class="lg:col-span-4 space-y-6">
                            <div class="space-y-3">
                                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Logo Website</label>
                                <div class="aspect-[3/1] rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200 flex flex-col items-center justify-center relative group cursor-pointer overflow-hidden" onclick="document.getElementById('logo-input').click()">
                                    @if(isset($settings['site_logo']))
                                        <img id="logo-preview" src="{{ asset('storage/' . $settings['site_logo']) }}" class="h-12 object-contain">
                                    @else
                                        <i class="fas fa-plus text-slate-300 mb-1"></i>
                                        <span class="text-[9px] font-bold text-slate-400 uppercase">Tải Logo</span>
                                    @endif
                                    <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[10px] font-bold uppercase tracking-widest">Thay đổi</div>
                                    <input type="file" name="site_logo" id="logo-input" class="hidden" onchange="previewFile(this, 'logo-preview')" accept="image/*">
                                    @error('site_logo') <p class="text-rose-500 text-[9px] font-bold mt-1 block text-center uppercase">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div class="space-y-3">
                                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Favicon (Small Icon)</label>
                                <div class="w-16 h-16 rounded-xl bg-slate-50 border-2 border-dashed border-slate-200 flex flex-col items-center justify-center relative group cursor-pointer overflow-hidden" onclick="document.getElementById('favicon-input').click()">
                                    @if(isset($settings['site_favicon']))
                                        <img id="favicon-preview" src="{{ asset('storage/' . $settings['site_favicon']) }}" class="w-8 h-8 object-contain">
                                    @else
                                        <i class="fas fa-image text-slate-300 text-xs"></i>
                                    @endif
                                    <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[8px] font-bold uppercase tracking-widest">Sửa</div>
                                    <input type="file" name="site_favicon" id="favicon-input" class="hidden" onchange="previewFile(this, 'favicon-preview')" accept="image/*">
                                    @error('site_favicon') <p class="text-rose-500 text-[8px] font-bold mt-1 block text-center uppercase">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Basic Info Inputs -->
                        <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1">Tên đơn vị vận hành</label>
                                <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name'] ?? '') }}" 
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-800 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
                                @error('company_name') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1">Tiêu đề Website (SEO Title)</label>
                                <input type="text" name="site_title" value="{{ old('site_title', $settings['site_title'] ?? '') }}" 
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-800 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
                                @error('site_title') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="md:col-span-2 space-y-2">
                                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1">Khẩu hiệu / Slogan</label>
                                <input type="text" name="site_slogan" value="{{ $settings['site_slogan'] ?? '' }}" 
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-medium text-slate-700 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
                            </div>
                        </div>
                    </div>
                </section>

                <hr class="border-slate-100">

                <!-- Advanced Tabs Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <!-- Contact Column -->
                    <section class="space-y-8">
                        <div class="flex items-center gap-3">
                            <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
                            <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Thông tin liên hệ</h2>
                        </div>
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Địa chỉ trụ sở</label>
                                <input type="text" name="address" value="{{ old('address', $settings['address'] ?? '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-medium text-slate-700 focus:bg-white focus:border-emerald-400 outline-none transition-all">
                                @error('address') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Hotline</label>
                                    <input type="text" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 focus:bg-white focus:border-emerald-400 outline-none transition-all">
                                    @error('phone') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 focus:bg-white focus:border-emerald-400 outline-none transition-all">
                                    @error('email') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Google Maps (Iframe/URL)</label>
                                <textarea name="google_maps" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-medium text-slate-600 focus:bg-white outline-none transition-all">{{ $settings['google_maps'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Payment & Shipping -->
                    <section class="space-y-8">
                        <div class="flex items-center gap-3">
                            <div class="w-1.5 h-6 bg-amber-500 rounded-full"></div>
                            <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Thanh toán & Vận chuyển</h2>
                        </div>
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Thông tin số tài khoản (Dùng cho CK)</label>
                                <textarea name="bank_info" rows="2" placeholder="Vietcombank - 123456789 - NGUYEN VAN A" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-700 focus:bg-white outline-none transition-all">{{ old('bank_info', $settings['bank_info'] ?? '') }}</textarea>
                                @error('bank_info') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Hotline Chốt đơn</label>
                                    <input type="text" name="order_phone" value="{{ old('order_phone', $settings['order_phone'] ?? '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 focus:bg-white outline-none">
                                    @error('order_phone') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Phí ship đồng giá (đ)</label>
                                    <input type="number" name="shipping_fee" value="{{ old('shipping_fee', $settings['shipping_fee'] ?? '0') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 focus:bg-white outline-none">
                                    @error('shipping_fee') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <hr class="border-slate-100">

                <!-- SEO & Meta -->
                <section>
                    <div class="flex items-center mb-8 gap-3">
                        <div class="w-1.5 h-6 bg-rose-500 rounded-full"></div>
                        <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Cấu hình SEO & Metadata</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Từ khóa tìm kiếm (Keywords)</label>
                            <textarea name="meta_keywords" rows="3" placeholder="thiết bị điện tử, macbook pro, iphone 15..." 
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3 px-4 text-sm font-medium text-slate-700 focus:bg-white focus:border-rose-400 outline-none transition-all">{{ $settings['meta_keywords'] ?? '' }}</textarea>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Mô tả Website (Meta Description)</label>
                            <textarea name="meta_description" rows="3" placeholder="Chuyên cung cấp các sản phẩm công nghệ chính hãng..." 
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3 px-4 text-sm font-medium text-slate-700 focus:bg-white focus:border-rose-400 outline-none transition-all">{{ $settings['meta_description'] ?? '' }}</textarea>
                        </div>
                    </div>
                </section>

                <hr class="border-slate-100">

                <!-- Social Ecosystem -->
                <section>
                    <div class="flex items-center mb-8 gap-3">
                        <div class="w-1.5 h-6 bg-blue-500 rounded-full"></div>
                        <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Hệ sinh thái Social</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="flex items-center p-3 rounded-2xl border border-slate-100 hover:border-indigo-100 transition-all bg-white shadow-sm space-x-4">
                            <div class="w-10 h-10 flex items-center justify-center bg-[#1877F2] text-white rounded-xl">
                                <i class="fab fa-facebook-f"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block text-[9px] font-bold text-slate-300 uppercase tracking-widest leading-none mb-1">Facebook</label>
                                <input type="text" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" placeholder="Link..." class="w-full bg-transparent border-none p-0 text-xs font-bold text-slate-700 focus:ring-0">
                            </div>
                        </div>
                        <div class="flex items-center p-3 rounded-2xl border border-slate-100 hover:border-rose-100 transition-all bg-white shadow-sm space-x-4">
                            <div class="w-10 h-10 flex items-center justify-center bg-black text-white rounded-xl">
                                <i class="fab fa-tiktok"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block text-[9px] font-bold text-slate-300 uppercase tracking-widest leading-none mb-1">TikTok</label>
                                <input type="text" name="tiktok_url" value="{{ $settings['tiktok_url'] ?? '' }}" placeholder="Link..." class="w-full bg-transparent border-none p-0 text-xs font-bold text-slate-700 focus:ring-0">
                            </div>
                        </div>
                        <div class="flex items-center p-3 rounded-2xl border border-slate-100 hover:border-blue-100 transition-all bg-white shadow-sm space-x-4">
                            <div class="w-10 h-10 flex items-center justify-center bg-blue-400 text-white rounded-xl">
                                <i class="fas fa-comment"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <label class="block text-[9px] font-bold text-slate-300 uppercase tracking-widest leading-none mb-1">Zalo Hotline</label>
                                <input type="text" name="zalo_phone" value="{{ $settings['zalo_phone'] ?? '' }}" placeholder="Số đt..." class="w-full bg-transparent border-none p-0 text-xs font-bold text-slate-700 focus:ring-0">
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="px-8 py-6 bg-slate-900 flex flex-col md:flex-row items-center justify-end gap-4">
                <button type="submit" class="w-full md:w-auto px-12 py-4 bg-white text-indigo-600 font-black rounded-2xl text-[12px] hover:bg-indigo-50 transition-all active:scale-[0.98] uppercase tracking-widest shadow-xl shadow-indigo-500/10">
                    <i class="fas fa-check-circle mr-2"></i> XÁC NHẬN LƯU TẤT CẢ
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function previewFile(input, previewId) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById(previewId);
                    if (preview.tagName === 'IMG') {
                        preview.src = e.target.result;
                    } else {
                        // If it was a placeholder icon, replace with img
                        const parent = preview.parentElement;
                        const img = document.createElement('img');
                        img.id = previewId;
                        img.src = e.target.result;
                        img.className = previewId.includes('logo') ? 'h-12 object-contain' : 'w-8 h-8 object-contain';
                        parent.innerHTML = '';
                        parent.appendChild(img);
                        // Re-add overlay
                        const overlay = document.createElement('div');
                        overlay.className = "absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[10px] font-bold uppercase tracking-widest";
                        overlay.innerText = "Thay đổi";
                        parent.appendChild(overlay);
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @endpush
</div>
@endsection
