<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUẢN TRỊ HỆ THỐNG - @yield('title', 'Trang chủ')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Quill Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-item-active { background-color: #f1f5f9; color: #4f46e5 !important; border-right: 4px solid #4f46e5; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .ql-container { font-family: 'Inter', sans-serif !important; font-size: 14px !important; }
        .ql-toolbar { border-top-left-radius: 12px; border-top-right-radius: 12px; background: white; border-color: #e2e8f0 !important; }
        .ql-container { border-bottom-left-radius: 12px; border-bottom-right-radius: 12px; background: #f8fafc; border-color: #e2e8f0 !important; }
        
        @media (max-width: 768px) {
            .sidebar-mobile-open { transform: translateX(0) !important; }
            .sidebar-closed { transform: translateX(-100%); }
            aside { position: fixed; top: 0; left: 0; height: 100vh; z-index: 50; transition: transform 0.3s ease-in-out; }
            #sidebar-backdrop.active { display: block; }
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-40 hidden backdrop-blur-sm transition-opacity" onclick="toggleSidebar()"></div>
    <aside id="admin-sidebar" class="w-64 bg-white border-r border-gray-200 flex flex-col sidebar-closed md:translate-x-0 md:static transition-transform duration-300 ease-in-out">
        <div class="p-6 h-full flex flex-col">
            <div class="flex items-center gap-3 mb-10 px-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-200">
                    <i class="fas fa-store text-white text-sm"></i>
                </div>
                <span class="text-lg font-extrabold tracking-tight text-slate-800 uppercase">Admin Panel</span>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto pr-2">
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-4 mb-2 mt-4">Tổng quan</div>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.dashboard') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-chart-line w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Bảng điều khiển</span>
                </a>

                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-4 mb-2 mt-6">Sản phẩm & Kho</div>
                
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.categories.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-layer-group w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Danh mục</span>
                </a>

                <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.brands.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-shield-halved w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Thương hiệu</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.products.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-box w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Sản phẩm</span>
                </a>

                <a href="{{ route('admin.attributes.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.attributes.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-tags w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Thuộc tính</span>
                </a>

                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-4 mb-2 mt-6">Giao dịch</div>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.orders.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-shopping-cart w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Đơn hàng</span>
                </a>

                <a href="{{ route('admin.suppliers.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.suppliers.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-truck-field w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Nhà cung cấp</span>
                </a>

                <a href="{{ route('admin.purchase_orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.purchase_orders.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-file-invoice w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Nhập kho</span>
                </a>

                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-4 mb-2 mt-6">Nội dung & Ưu đãi</div>

                <a href="{{ route('admin.banners.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.banners.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-images w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Banner Quảng cáo</span>
                </a>

                <a href="{{ route('admin.blogs.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.blogs.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-newspaper w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Tin tức</span>
                </a>

                <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.coupons.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-ticket w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Mã giảm giá</span>
                </a>

                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-4 mb-2 mt-6">Quản trị</div>

                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.users.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-users-gear w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Người dùng</span>
                </a>

                <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.contacts.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-envelope-open-text w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Liên hệ</span>
                </a>

                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition duration-200 group hover:bg-slate-50 {{ request()->routeIs('admin.settings.*') ? 'sidebar-item-active' : 'text-slate-600' }}">
                    <i class="fas fa-gear w-5 text-center"></i>
                    <span class="text-[13px] font-semibold">Cài đặt</span>
                </a>
            </nav>

            <div class="pt-6 border-t border-gray-100 mt-6 -mx-2 px-2">
                <div class="flex items-center gap-3 px-4 py-2">
                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center font-bold text-xs text-indigo-600 border border-slate-200">
                        {{ substr(auth()->user()->name ?? 'AD', 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[11px] font-bold text-slate-800 truncate">{{ auth()->user()->name ?? 'Administrator' }}</div>
                        <div class="text-[9px] text-gray-400 font-medium uppercase tracking-tighter">Quản trị viên</div>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-rose-500 transition duration-200">
                            <i class="fas fa-power-off text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative min-w-0">
        <!-- Top Header -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 md:px-8 z-10 w-full relative">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="md:hidden w-10 h-10 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-50 border border-slate-200">
                    <i class="fas fa-bars"></i>
                </button>
                <h2 class="text-sm font-bold text-slate-800 tracking-tight">
                    @yield('title', 'Trang chủ')
                </h2>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="hidden lg:flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200">
                    <i class="fas fa-search text-slate-300 text-xs"></i>
                    <input type="text" placeholder="Tìm kiếm nhanh..." class="bg-transparent border-none text-[11px] font-medium focus:ring-0 w-40 placeholder-slate-400">
                </div>
                
                <button class="relative w-9 h-9 rounded-lg bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-indigo-50 hover:text-indigo-600 transition duration-200 border border-slate-200">
                    <i class="fas fa-bell text-sm"></i>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 border-2 border-white rounded-full"></span>
                </button>
            </div>
        </header>

        <!-- Main Viewport -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-8 bg-[#f8fafc]">
            <div class="max-w-[1400px] mx-auto">
                @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-xl flex items-center gap-4 mb-6 animate-fade-in shadow-sm">
                    <i class="fas fa-circle-check text-emerald-500"></i>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
                @endif

                @if(session('error'))
                <div class="bg-rose-50 border border-rose-100 text-rose-700 px-6 py-4 rounded-xl flex items-center gap-4 mb-6 animate-fade-in shadow-sm">
                    <i class="fas fa-circle-exclamation text-rose-500"></i>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
                @endif

                @if($errors->any())
                <div class="bg-amber-50 border border-amber-100 text-amber-700 px-6 py-4 rounded-xl mb-6 animate-fade-in shadow-sm">
                    <div class="flex items-center gap-3 mb-2">
                        <i class="fas fa-triangle-exclamation text-amber-500"></i>
                        <span class="text-sm font-bold uppercase tracking-wider">Lỗi nhập liệu</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li class="text-[13px] font-medium opacity-90">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                @yield('content')
            </div>
            
        </main>
    </div>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('sidebar-mobile-open');
            sidebar.classList.toggle('sidebar-closed');
            backdrop.classList.toggle('hidden');
            backdrop.classList.toggle('active');
        }
    </script>
    @stack('scripts')
</body>
</html>
