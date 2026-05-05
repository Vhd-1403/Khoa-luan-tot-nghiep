@extends('admin.layouts.app')

@section('title', 'Thêm nhà cung cấp mới')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Thêm nhà cung cấp mới</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Đăng ký thông tin đối tác cung ứng mới vào hệ thống quản lý.</p>
    </div>
    <a href="{{ route('admin.suppliers.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.suppliers.store') }}" method="POST" class="p-4 md:p-8 space-y-6 md:space-y-8">
            @csrf
            
            <section class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-6 bg-indigo-600 rounded-full"></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Thông tin doanh nghiệp</h2>
                </div>
                
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Tên Nhà cung cấp <span class="text-rose-500">*</span></label>
                    <div class="relative group">
                        <i class="fas fa-building absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-bold text-slate-800 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-400" 
                            placeholder="VD: Công ty TNHH Logistics Toàn Cầu">
                    </div>
                    @error('name') <p class="text-rose-500 text-[11px] font-semibold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="space-y-4 pt-4">
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Thông tin liên lạc</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Số điện thoại <span class="text-rose-500">*</span></label>
                        <div class="relative group">
                            <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500 transition-colors"></i>
                            <input type="text" name="phone" value="{{ old('phone') }}" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium text-slate-700 focus:ring-4 focus:ring-emerald-50/50 focus:border-emerald-500 transition-all outline-none placeholder-slate-400" 
                                placeholder="09xx xxx xxx">
                            @error('phone') <p class="text-rose-500 text-[11px] font-semibold mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Địa chỉ Email</label>
                        <div class="relative group">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500 transition-colors"></i>
                            <input type="email" name="email" value="{{ old('email') }}" 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium text-slate-700 focus:ring-4 focus:ring-emerald-50/50 focus:border-emerald-500 transition-all outline-none placeholder-slate-400" 
                                placeholder="example@supplier.com">
                            @error('email') <p class="text-rose-500 text-[11px] font-semibold mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="space-y-4 pt-4">
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-6 bg-rose-500 rounded-full"></div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Văn phòng / Địa chỉ</h2>
                </div>
                
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Địa chỉ chi tiết <span class="text-rose-500">*</span></label>
                    <div class="relative group">
                        <i class="fas fa-map-location-dot absolute left-4 top-5 text-slate-300 group-focus-within:text-rose-500 transition-colors"></i>
                        <textarea name="address" rows="3" 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium text-slate-700 focus:ring-4 focus:ring-rose-50/50 focus:border-rose-500 transition-all outline-none placeholder-slate-400 italic" 
                            placeholder="Số nhà, tên đường, quận/huyện, tỉnh/thành phố...">{{ old('address') }}</textarea>
                    </div>
                    @error('address') <p class="text-rose-500 text-[11px] font-semibold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </section>

            <div class="pt-8 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-10 py-3 bg-slate-900 text-white font-bold rounded-xl text-sm hover:bg-black shadow-lg shadow-slate-200 transition-all active:scale-[0.98] flex items-center gap-2 uppercase tracking-widest">
                    <i class="fas fa-plus-circle text-xs text-indigo-400"></i> ĐĂNG KÝ NHÀ CUNG CẤP
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
