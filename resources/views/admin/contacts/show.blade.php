@extends('admin.layouts.app')

@section('title', 'Chi tiết liên hệ - ' . $contact->subject)

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Chi tiết liên hệ</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Xem chi tiết nội dung tin nhắn và phản hồi khách hàng.</p>
    </div>
    <a href="{{ route('admin.contacts.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Quay lại
    </a>
</div>

<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <!-- Message Header -->
        <div class="px-8 py-6 bg-slate-50/50 border-b border-slate-200 flex flex-col md:flex-row md:justify-between md:items-center gap-6">
            <div class="space-y-3">
                <h2 class="text-[18px] font-extrabold text-slate-900 tracking-tight leading-tight uppercase">{{ $contact->subject }}</h2>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="px-3 py-1 bg-indigo-600 text-white rounded-full text-[10px] font-bold uppercase tracking-wider">Từ: {{ $contact->name }}</span>
                    <span class="text-[12px] text-indigo-500 font-semibold lowercase italic">{{ $contact->email }}</span>
                </div>
            </div>
            <div class="bg-white px-5 py-3 rounded-xl border border-slate-200 shadow-sm text-right shrink-0">
                <span class="text-[10px] text-slate-400 block mb-1 font-bold uppercase tracking-widest leading-none">Ngày nhận</span>
                <span class="text-[12px] font-bold text-slate-700 tracking-tight uppercase">{{ $contact->created_at->format('d/m/Y - H:i') }}</span>
            </div>
        </div>
        
        <!-- Message Content -->
        <div class="p-8">
            <div class="bg-slate-50/50 rounded-2xl p-8 border border-slate-100 shadow-inner relative overflow-hidden group">
                <div class="absolute -top-6 -left-6 text-slate-100/50 text-[100px] transition group-hover:-rotate-12 duration-700 pointer-events-none italic">
                    <i class="fas fa-quote-left"></i>
                </div>
                <div class="relative z-10 text-[14px] text-slate-700 font-medium leading-relaxed italic">
                    {!! nl2br(e($contact->message)) !!}
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-200 flex justify-end gap-3">
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Xác nhận xóa bỏ tin nhắn này?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-2.5 bg-white text-rose-600 border border-rose-100 rounded-xl text-[11px] font-bold uppercase tracking-widest hover:bg-rose-600 hover:text-white transition duration-300 shadow-sm flex items-center gap-2 italic">
                    <i class="fas fa-trash-can text-[13px]"></i> Xóa tin nhắn
                </button>
            </form>
            <a href="mailto:{{ $contact->email }}" class="px-8 py-2.5 bg-slate-900 text-white rounded-xl text-[11px] font-bold uppercase tracking-widest shadow-lg hover:bg-black transition duration-300 flex items-center gap-3 group italic">
                <i class="fas fa-reply text-indigo-400 group-hover:-translate-x-1 group-hover:-translate-y-1 transition duration-300"></i> Phản hồi khách hàng
            </a>
        </div>
    </div>
</div>
@endsection
