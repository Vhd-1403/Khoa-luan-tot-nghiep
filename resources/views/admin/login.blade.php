<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập hệ thống - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] flex items-center justify-center min-h-screen p-6">
    <div class="max-w-[440px] w-full">
        <div class="bg-white rounded-[2rem] p-6 sm:p-10 shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-100 relative overflow-hidden">
            <!-- Decorative circle -->
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-50 rounded-full opacity-50"></div>
            
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-10 justify-center">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-100">
                        <i class="fas fa-store text-white"></i>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-slate-800 uppercase">Admin Portal</span>
                </div>

                <div class="mb-10 text-center">
                    <h1 class="text-2xl font-bold text-slate-900 mb-2">Chào mừng trở lại!</h1>
                    <p class="text-sm text-slate-500 font-medium">Vui lòng đăng nhập để quản trị hệ thống</p>
                </div>

                @if($errors->any())
                    <div class="bg-rose-50 border border-rose-100 text-rose-600 p-4 rounded-xl mb-8 text-xs font-semibold flex items-center gap-3">
                        <i class="fas fa-circle-exclamation"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="space-y-5">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700 ml-1 uppercase tracking-wider">Địa chỉ Email</label>
                            <div class="relative group">
                                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                <input type="email" name="email" value="{{ old('email') }}" required 
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-300" 
                                    placeholder="admin@example.com">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-700 ml-1 uppercase tracking-wider">Mật khẩu</label>
                            <div class="relative group">
                                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                <input type="password" name="password" required 
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none placeholder-slate-300" 
                                    placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-100 cursor-pointer">
                            <span class="text-xs font-semibold text-slate-500 group-hover:text-slate-800 transition-colors">Ghi nhớ đăng nhập</span>
                        </label>
                        <a href="#" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl text-sm hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                        ĐĂNG NHẬP <i class="fas fa-arrow-right-to-bracket ml-1"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="text-center mt-10">
            <a href="/" class="text-xs font-bold text-slate-400 hover:text-indigo-600 transition-colors flex items-center justify-center gap-2">
                <i class="fas fa-arrow-left text-[10px]"></i> Quay lại trang chủ khách hàng
            </a>
        </div>
    </div>
</body>
</html>
