@extends('admin.layouts.app')

@section('title', 'Hộp thư liên hệ')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Hộp thư liên hệ</h1>
    <p class="text-[13px] text-slate-500 font-medium mt-1">Tin nhắn, yêu cầu hỗ trợ và phản hồi từ khách hàng qua Website.</p>
</div>

<!-- Contacts Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Trạng thái</th>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Người gửi</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Nội dung / Chủ đề</th>
                    <th class="hidden md:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thời gian</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($contacts as $contact)
                <tr class="hover:bg-slate-50/50 transition-colors group {{ $contact->is_read == 0 ? 'bg-indigo-50/30' : '' }}">
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-center">
                        @if($contact->is_read == 0)
                            <div class="flex items-center justify-center">
                                <span class="relative flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-600"></span>
                                </span>
                            </div>
                        @else
                            <i class="fas fa-check-circle text-slate-200 text-lg mx-auto block"></i>
                        @endif
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap">
                        <div class="text-[14px] font-bold text-slate-800 leading-snug">{{ $contact->name }}</div>
                        <div class="text-[11px] text-slate-400 font-medium mt-0.5">{{ $contact->email }}</div>
                        <div class="sm:hidden mt-2 text-[11px] font-bold text-slate-600 italic line-clamp-1">{{ $contact->subject }}</div>
                        <div class="md:hidden mt-1 text-[10px] text-slate-400 italic">{{ $contact->created_at->diffForHumans() }}</div>
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4">
                        <div class="text-[13px] font-bold text-slate-700 mb-0.5 line-clamp-1 italic">{{ $contact->subject }}</div>
                        <div class="text-[12px] text-slate-400 line-clamp-1 italic leading-relaxed">{{ Str::limit($contact->message, 80) }}</div>
                    </td>
                    <td class="hidden md:table-cell px-8 py-4 whitespace-nowrap text-center text-[11px] font-bold text-slate-400 font-mono uppercase italic">
                        {{ $contact->created_at->diffForHumans() }}
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="w-10 h-10 inline-flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100 shadow-sm" title="Xem nội dung">
                                <i class="fas fa-envelope-open-text text-[15px]"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-inbox text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium uppercase tracking-widest">Hộp thư hiện đang trống rỗng.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $contacts->links() }}
    </div>
    @endif
</div>
@endsection
