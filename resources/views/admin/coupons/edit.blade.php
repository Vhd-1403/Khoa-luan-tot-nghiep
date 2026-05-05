@extends('admin.layouts.app')

@section('title', 'Hiệu chỉnh mã giảm giá: ' . $coupon->code)

@section('content')
<!-- Header tiêu chuẩn -->
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Chỉnh sửa mã giảm giá</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Cập nhật tham số và điều kiện áp dụng cho mã: <span class="font-bold text-indigo-600 font-mono">#{{ $coupon->code }}</span></p>
    </div>
    <a href="{{ route('admin.coupons.index') }}" class="w-full sm:w-auto px-4 py-2.5 bg-white border border-slate-200 rounded-xl shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-7xl mx-auto">
    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">
            
            <!-- Cột nội dung chính (Trái - 8/12) -->
            <div class="lg:col-span-8 space-y-6 md:space-y-8">
                <!-- Card Thông tin mã -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/30 flex items-center gap-3">
                        <div class="w-1.5 h-6 bg-indigo-600 rounded-full"></div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Cấu hình ưu đãi</h3>
                    </div>
                    <div class="p-8 space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Mã Code -->
                            <div class="space-y-2">
                                <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Mã giảm giá (Code) <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <i class="fas fa-ticket absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                    <input type="text" name="code" value="{{ old('code', $coupon->code) }}" required 
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-extrabold text-indigo-600 focus:ring-4 focus:ring-indigo-100 placeholder-slate-300 transition-all outline-none font-mono uppercase tracking-widest">
                                </div>
                                @error('code') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Loại giảm giá -->
                            <div class="space-y-2">
                                <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Loại ưu đãi <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="type" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none appearance-none focus:ring-4 focus:ring-indigo-100 transition-all cursor-pointer">
                                        <option value="fixed" {{ old('type', $coupon->type) == 'fixed' ? 'selected' : '' }}>Giảm tiền mặt (đ)</option>
                                        <option value="percent" {{ old('type', $coupon->type) == 'percent' ? 'selected' : '' }}>Giảm phần trăm (%)</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                                @error('type') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Giá trị -->
                            <div class="space-y-2">
                                <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Giá trị giảm <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <i class="fas fa-hand-holding-dollar absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500 transition-colors"></i>
                                    <input type="number" step="0.01" name="value" value="{{ old('value', $coupon->value) }}" required 
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-50 transition-all outline-none">
                                </div>
                                @error('value') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Đơn hàng tối thiểu -->
                            <div class="space-y-2">
                                <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Đơn hàng tối thiểu <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <i class="fas fa-cart-shopping absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-amber-500 transition-colors"></i>
                                    <input type="number" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" 
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-amber-50 transition-all outline-none">
                                </div>
                                @error('min_order_amount') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Thời gian -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/30 flex items-center gap-3">
                        <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Thời gian áp dụng</h3>
                    </div>
                    <div class="p-8 space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Ngày bắt đầu -->
                            <div class="space-y-2">
                                <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Ngày bắt đầu <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <i class="far fa-calendar-check absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500 transition-colors"></i>
                                    <input type="date" name="start_date" value="{{ old('start_date', $coupon->start_date ? \Carbon\Carbon::parse($coupon->start_date)->format('Y-m-d') : '') }}" required 
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-50 transition-all outline-none">
                                </div>
                                @error('start_date') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Ngày kết thúc -->
                            <div class="space-y-2">
                                <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Ngày kết thúc <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <i class="far fa-calendar-xmark absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-rose-500 transition-colors"></i>
                                    <input type="date" name="end_date" value="{{ old('end_date', $coupon->end_date ? \Carbon\Carbon::parse($coupon->end_date)->format('Y-m-d') : '') }}" required 
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-rose-50 transition-all outline-none">
                                </div>
                                @error('end_date') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cột phụ (Phải - 4/12) -->
            <div class="lg:col-span-4 space-y-6 md:space-y-8">
                <!-- Card Hành động -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="p-8 space-y-4">
                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl text-sm hover:bg-black shadow-xl shadow-indigo-100 transition-all active:scale-[0.98] flex items-center justify-center gap-2 uppercase tracking-widest">
                            <i class="fas fa-check-circle mr-1"></i> XÁC NHẬN CẬP NHẬT
                        </button>
                    </div>
                </div>

                <!-- Card Thiết lập nâng cao -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/30 flex items-center gap-3">
                        <div class="w-1.5 h-6 bg-amber-500 rounded-full"></div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Thiết lập giới hạn</h3>
                    </div>
                    <div class="p-8 space-y-6">
                        <!-- Giới hạn lượt dùng -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Lượt dùng tối đa <span class="text-rose-500">*</span></label>
                            <div class="relative group">
                                <i class="fas fa-users-gear absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                <input type="number" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}" 
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-50 outline-none transition-all" 
                                    placeholder="Vô hạn nếu để trống">
                            </div>
                            @error('usage_limit') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Trạng thái -->
                        <div class="space-y-3">
                            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 block border-b border-slate-50 pb-2">Trạng thái mã</label>
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="status" value="1" {{ old('status', $coupon->status) == 1 ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300">
                                    <span class="text-sm font-bold text-slate-600 group-hover:text-indigo-600 transition-colors">Đang hoạt động</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="status" value="0" {{ old('status', $coupon->status) == 0 ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300">
                                    <span class="text-sm font-bold text-slate-600 group-hover:text-rose-500 transition-colors">Tạm dừng</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
