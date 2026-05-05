@extends('admin.layouts.app')

@section('title', 'Thêm thành viên mới')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Thêm thành viên mới</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Cấp quyền truy cập hệ thống cho nhân viên hoặc khách hàng mới.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-4 md:p-8 space-y-4 md:space-y-6">
            @csrf
            
            <div class="space-y-6">
                <!-- Họ tên -->
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Họ và tên <span class="text-rose-500">*</span></label>
                    <div class="relative group">
                        <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-300" 
                            placeholder="Nhập tên đầy đủ...">
                    </div>
                    @error('name') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Địa chỉ Email <span class="text-rose-500">*</span></label>
                    <div class="relative group">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-300" 
                            placeholder="example@domain.com">
                    </div>
                    @error('email') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Mật khẩu -->
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Mật khẩu khởi tạo <span class="text-rose-500">*</span></label>
                    <div class="relative group">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        <input type="password" name="password" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-300">
                    </div>
                    @error('password') <p class="text-rose-500 text-[11px] font-semibold mt-1.5 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Vai trò -->
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-slate-700 ml-1 uppercase tracking-wider">Vai trò hệ thống</label>
                    <div class="relative group">
                        <i class="fas fa-shield-halved absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        <select name="role_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-100 outline-none transition-all cursor-pointer appearance-none">
                            <option value="2">Khách hàng (Customer)</option>
                            <option value="1">Quản trị viên (Administrator)</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 pointer-events-none text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-10 py-2.5 bg-indigo-600 text-white font-bold rounded-xl text-sm hover:bg-black shadow-lg shadow-indigo-100 transition-all active:scale-[0.98] flex items-center gap-2">
                    <i class="fas fa-save text-xs"></i> LƯU THÀNH VIÊN
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
