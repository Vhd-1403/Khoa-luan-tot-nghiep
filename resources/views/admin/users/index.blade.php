@extends('admin.layouts.app')

@section('title', 'Quản lý tài khoản')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Danh sách tài khoản</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý nhân viên, cộng tác viên và cơ sở dữ liệu khách hàng.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-sm">
        <i class="fas fa-user-plus mr-2"></i> THÊM TÀI KHOẢN
    </a>
</div>

<!-- Search & Filter Card -->
<div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 mb-8 border border-slate-200">
    <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
        <div class="relative flex-1 group">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm theo tên, email hoặc ID..." class="w-full pl-11 pr-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 sm:flex-none bg-slate-800 text-white font-bold py-2.5 px-8 rounded-xl hover:bg-slate-900 transition text-sm">
                TÌM KIẾM
            </button>
            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="bg-slate-100 text-slate-500 font-bold py-2.5 px-6 rounded-xl hover:bg-slate-200 transition text-sm flex items-center justify-center">
                    HỦY
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Users Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thành viên</th>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Liên hệ / Vai trò</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Ngày tham gia</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($users as $user)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-extrabold border border-indigo-100 shadow-sm uppercase text-xs md:text-sm">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="ml-3 md:ml-4">
                                <div class="text-[13px] md:text-[14px] font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $user->name }}</div>
                                <div class="text-[10px] md:text-[11px] text-slate-400 font-medium">
                                    ID: #{{ $user->id }}
                                    <span class="sm:hidden ml-1">| {{ $user->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 md:px-8 py-4">
                        <div class="text-[12px] md:text-[13px] font-medium text-slate-600 mb-1 md:mb-1.5 truncate max-w-[150px] md:max-w-none">{{ $user->email }}</div>
                        @if($user->role_id == 1)
                            <span class="px-2 py-0.5 bg-rose-50 text-rose-600 rounded-md font-bold text-[9px] md:text-[10px] uppercase border border-rose-100">Admin</span>
                        @else
                            <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded-md font-bold text-[9px] md:text-[10px] uppercase border border-blue-100">User</span>
                        @endif
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4 text-center whitespace-nowrap text-[12px] text-slate-500 font-semibold">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.users.edit', $user) }}" class="w-9 h-9 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100" title="Chỉnh sửa">
                                <i class="fas fa-user-pen text-xs"></i>
                            </a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100" onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?')" title="Xóa">
                                    <i class="fas fa-user-xmark text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-8 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-users-slash text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium">Không tìm thấy tài khoản người dùng nào.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
