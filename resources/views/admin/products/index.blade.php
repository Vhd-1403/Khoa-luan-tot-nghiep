@extends('admin.layouts.app')

@section('title', 'Quản lý sản phẩm')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Danh sách sản phẩm</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Quản lý kho hàng, giá bán và thông tin sản phẩm.</p>
    </div>
    <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <a href="{{ route('admin.products.export', request()->all()) }}" class="w-full sm:w-auto bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center justify-center transition-all border border-emerald-100 text-[12px] md:text-sm uppercase tracking-wider">
            <i class="fas fa-file-excel mr-2"></i> XUẤT EXCEL
        </a>
        <a href="{{ route('admin.products.create') }}" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl inline-flex items-center justify-center shadow-lg shadow-indigo-100 transition-all active:scale-95 text-[12px] md:text-sm uppercase tracking-wider">
            <i class="fas fa-plus mr-2"></i> THÊM MỚI
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 mb-8 border border-slate-200">
    <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
        <div class="md:col-span-1">
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Tìm kiếm</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tên SP, SKU..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Danh mục</label>
            <select name="category_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                <option value="">Tất cả</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Trạng thái kho</label>
            <select name="stock_status" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                <option value="">Tất cả</option>
                <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>Còn hàng</option>
                <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Sắp hết</option>
                <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Hết hàng</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Thương hiệu</label>
            <select name="brand_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                <option value="">Tất cả</option>
                @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Hiển thị</label>
            <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                <option value="">Tất cả</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Đang hiện</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Đang ẩn</option>
            </select>
        </div>
        <div class="sm:col-span-2 lg:col-span-1 flex gap-2">
            <button type="submit" class="flex-1 bg-slate-800 text-white font-bold py-2.5 rounded-lg hover:bg-slate-900 transition text-sm"> Lọc </button>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 bg-slate-100 text-slate-500 font-bold rounded-lg hover:bg-slate-200 transition text-sm flex items-center justify-center">Hủy</a>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Sản phẩm</th>
                    <th class="hidden md:table-cell px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Danh mục</th>
                    <th class="px-4 md:px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tồn kho</th>
                    <th class="hidden sm:table-cell px-8 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Hiển thị</th>
                    <th class="px-4 md:px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($products as $product)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-4 md:px-8 py-4">
                        <div class="flex items-center gap-3 md:gap-4">
                            <div class="h-12 w-12 md:h-14 md:w-14 rounded-xl bg-slate-50 flex-shrink-0 overflow-hidden border border-slate-100 shadow-sm">
                                @if($product->thumbnail)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($product->thumbnail, 'http') ? $product->thumbnail : asset('storage/' . $product->thumbnail) }}" class="h-full w-full object-cover">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-slate-200">
                                        <i class="fas fa-image text-xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="text-[13px] md:text-[14px] font-bold text-slate-800 transition-colors group-hover:text-indigo-600 truncate max-w-[150px] md:max-w-xs">{{ $product->name }}</div>
                                <div class="text-[10px] md:text-[11px] text-slate-400 font-medium">
                                    <span class="hidden sm:inline">SKU: {{ $product->sku ?? 'N/A' }} | </span>
                                    {{ $product->brand->name ?? 'Không rõ' }}
                                    <span class="md:hidden block mt-0.5 text-indigo-500 font-bold uppercase text-[9px]">{{ $product->category->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden md:table-cell px-8 py-4 whitespace-nowrap">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-md text-[11px] font-bold border border-indigo-100 uppercase tracking-tight">
                            {{ $product->category->name ?? 'Chưa phân loại' }}
                        </span>
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-center">
                        <div class="text-[14px] md:text-[15px] font-extrabold text-slate-900 font-mono">{{ $product->variants_sum_stock ?? 0 }}</div>
                        @php $totalStock = $product->variants_sum_stock ?? 0; @endphp
                        @if($totalStock == 0)
                            <span class="text-[9px] text-rose-500 font-bold uppercase tracking-widest mt-0.5">HẾT HÀNG</span>
                        @elseif($totalStock <= 10)
                            <span class="text-[9px] text-amber-500 font-bold uppercase tracking-widest mt-0.5">SẮP HẾT</span>
                        @else
                            <span class="text-[9px] text-emerald-500 font-bold uppercase tracking-widest mt-0.5">SẴN HÀNG</span>
                        @endif
                    </td>
                    <td class="hidden sm:table-cell px-8 py-4 whitespace-nowrap text-center">
                        @if($product->status == 1)
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-md font-bold text-[10px] border border-indigo-100 italic">HIỂN THỊ</span>
                        @else
                            <span class="px-2.5 py-1 bg-slate-50 text-slate-400 rounded-md font-bold text-[10px] border border-slate-100 italic">ẨN</span>
                        @endif
                    </td>
                    <td class="px-4 md:px-8 py-4 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.products.variants', $product) }}" class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition duration-200 border border-emerald-100 shadow-sm" title="Quản lý phiên bản">
                                <i class="fas fa-layer-group text-[13px] md:text-[15px]"></i>
                            </a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition duration-200 border border-indigo-100 shadow-sm" title="Sửa">
                                <i class="fas fa-pen-to-square text-[13px] md:text-[15px]"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition duration-200 border border-rose-100 shadow-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')" title="Xóa">
                                    <i class="fas fa-trash-can text-[13px] md:text-[15px]"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-box-open text-slate-200 text-2xl"></i>
                        </div>
                        <div class="text-[13px] text-slate-400 font-medium">Chưa có sản phẩm nào trong cửa hàng.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
