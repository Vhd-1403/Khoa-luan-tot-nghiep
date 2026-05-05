@extends('admin.layouts.app')

@section('title', 'Quản lý phiên bản: ' . $product->name)

@section('content')
<!-- Header -->
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-100">
            <i class="fas fa-layer-group text-xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight text-glow-indigo">Quản lý phiên bản</h1>
            <p class="text-[13px] text-slate-500 font-medium mt-1">Sản phẩm: <span class="text-indigo-600 font-bold">{{ $product->name }}</span></p>
        </div>
    </div>
    <div class="flex items-center gap-3 w-full sm:w-auto">
        <a href="{{ route('admin.products.edit', $product) }}" class="flex-1 sm:flex-none px-5 py-2.5 bg-white border border-slate-200 rounded-xl shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-all flex items-center justify-center gap-2">
            <i class="fas fa-arrow-left"></i> Quay lại Sửa SP
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Form thêm mới (Trái - 4/12) -->
    <div class="lg:col-span-4">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden sticky top-8">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                <i class="fas fa-plus-circle text-indigo-500 font-bold"></i>
                <h3 class="text-[11px] font-bold text-slate-700 uppercase tracking-[0.2em]">Thêm phiên bản mới</h3>
            </div>
            <form action="{{ route('admin.products.variants.store', $product) }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Mã định danh (SKU) <span class="text-rose-500">*</span></label>
                    <div class="relative group">
                        <i class="fas fa-barcode absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        <input type="text" name="sku" value="{{ old('sku') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-11 pr-4 text-sm font-bold text-slate-800 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all outline-none" placeholder="VD: IP15-PRO-BLK">
                    </div>
                    @error('sku') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Giá nhập</label>
                        <input type="number" name="purchase_price" value="{{ old('purchase_price') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 focus:ring-4 focus:ring-indigo-100 outline-none" placeholder="0">
                        @error('purchase_price') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Giá bán <span class="text-rose-500">*</span></label>
                        <input type="number" name="price" value="{{ old('price') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 focus:ring-4 focus:ring-indigo-100 outline-none" placeholder="0">
                        @error('price') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Tồn kho <span class="text-rose-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 focus:ring-4 focus:ring-indigo-100 outline-none">
                    @error('stock') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Thông số riêng (nếu có)</label>
                    <textarea name="specifications" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-[12px] font-medium text-slate-700 focus:ring-4 focus:ring-indigo-100 outline-none" placeholder="VD: Khối lượng tịnh: 1.2kg..."></textarea>
                </div>

                <div class="space-y-4 pt-2">
                    <label class="text-[11px] font-bold text-slate-700 uppercase tracking-widest block border-b border-slate-100 pb-2 ml-1">Thuộc tính</label>
                    <div class="space-y-3">
                        @foreach($attributes as $attr)
                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase w-20 shrink-0">{{ $attr->name }}</span>
                            <select name="attribute_values[]" class="flex-1 bg-white border border-slate-200 rounded-lg py-2 px-3 text-[11px] font-bold outline-none">
                                <option value="">-- CHỌN --</option>
                                @foreach($attr->values as $val)
                                <option value="{{ $val->id }}">{{ $val->value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Hình ảnh phiên bản</label>
                    <div class="aspect-video rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200 overflow-hidden relative group cursor-pointer" onclick="document.getElementById('variant-image-input').click()">
                        <div id="variant-placeholder" class="absolute inset-0 flex flex-col items-center justify-center p-4 text-slate-300 transition-all group-hover:scale-110">
                            <i class="fas fa-camera text-3xl mb-2"></i>
                            <span class="text-[9px] font-bold uppercase tracking-widest">Tải ảnh lên</span>
                        </div>
                        <img id="variant-preview" src="" class="absolute inset-0 w-full h-full object-cover hidden">
                        <div id="variant-overlay" class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-white hidden">
                            <i class="fas fa-sync text-xl"></i>
                        </div>
                    </div>
                    <input type="file" name="variant_image" id="variant-image-input" accept="image/*" class="hidden" onchange="previewVariantImage(this)">
                    @error('variant_image') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl text-[12px] font-bold uppercase tracking-widest hover:bg-black transition-all shadow-xl shadow-indigo-100 active:scale-[0.98]">
                    <i class="fas fa-plus mr-2"></i> THÊM PHIÊN BẢN
                </button>
            </form>
        </div>
    </div>

    <!-- Danh sách hiện tại (Phải - 8/12) -->
    <div class="lg:col-span-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-widest">Danh sách các phiên bản hiện có</h3>
                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-extrabold">{{ $product->variants->count() }} BẢN</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Ảnh</th>
                            <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Thông tin & Thuộc tính</th>
                            <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Giá & Kho</th>
                            <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($product->variants as $variant)
                        <tr class="hover:bg-slate-50/30 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="w-16 h-16 rounded-xl bg-slate-50 border border-slate-100 overflow-hidden shadow-sm">
                                    @if($variant->variant_image)
                                        <img src="{{ asset('storage/' . $variant->variant_image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-200">
                                            <i class="fas fa-image text-2xl"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-4">
                                <p class="text-[14px] font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $variant->sku }}</p>
                                <div class="flex flex-wrap gap-1.5 mt-2">
                                    @foreach($variant->attributeValues as $val)
                                    <div class="flex items-center">
                                        <span class="px-2 py-0.5 rounded-l-md bg-white border border-slate-200 text-[9px] font-bold text-slate-400 uppercase border-r-0">{{ $val->attribute->name }}</span>
                                        <span class="px-2 py-0.5 rounded-r-md bg-indigo-50 border border-indigo-100 text-[9px] font-extrabold text-indigo-600 uppercase">{{ $val->value }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-8 py-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[9px] font-bold text-slate-400 uppercase">Nhập:</span>
                                        <span class="text-[12px] font-bold text-slate-500 font-mono">{{ number_format($variant->purchase_price) }}đ</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[9px] font-bold text-slate-400 uppercase">Bán:</span>
                                        <div class="text-[15px] font-black text-emerald-600 font-mono">{{ number_format($variant->price) }}đ</div>
                                    </div>
                                    <div class="flex items-center gap-2 pt-1 border-t border-slate-50">
                                        <span @class([
                                            'w-2 h-2 rounded-full',
                                            'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]' => $variant->stock > 10,
                                            'bg-amber-500 animate-pulse' => $variant->stock <= 10 && $variant->stock > 0,
                                            'bg-rose-500' => $variant->stock == 0,
                                        ])></span>
                                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-tight">Tồn: {{ $variant->stock }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" 
                                        onclick="openEditModal({{ json_encode($variant) }}, {{ json_encode($variant->attributeValues->pluck('id')) }})"
                                        class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all flex items-center justify-center border border-indigo-100 shadow-sm">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.products.variants.destroy', $variant) }}" method="POST" onsubmit="return confirm('Xóa vĩnh viễn phiên bản này?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-all flex items-center justify-center border border-rose-100 shadow-sm">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 border border-slate-100">
                                    <i class="fas fa-layer-group text-slate-200 text-3xl"></i>
                                </div>
                                <h4 class="text-slate-400 font-bold uppercase tracking-[0.2em] text-[11px]">Chưa có phiên bản nào</h4>
                                <p class="text-slate-300 text-[13px] mt-2">Dùng form bên trái để thêm phiên bản đầu tiên cho sản phẩm này.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Chỉnh sửa biến thể -->
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4 sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="closeEditModal()"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden transform transition-all">
            <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest">Cập nhật phiên bản</h3>
                <button onclick="closeEditModal()" class="text-slate-400 hover:text-rose-500 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">SKU <span class="text-rose-500">*</span></label>
                        <input type="text" name="sku" id="edit_sku" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Tồn kho <span class="text-rose-500">*</span></label>
                        <input type="number" name="stock" id="edit_stock" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Giá nhập</label>
                        <input type="number" name="purchase_price" id="edit_purchase_price" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Giá bán</label>
                        <input type="number" name="price" id="edit_price" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Giá KM</label>
                        <input type="number" name="sale_price" id="edit_sale_price" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-bold text-slate-800 outline-none focus:ring-4 focus:ring-indigo-100">
                    </div>
                </div>

                <div class="space-y-4">
                    <label class="text-[11px] font-bold text-slate-700 uppercase tracking-widest block border-b border-slate-100 pb-2 ml-1">Thuộc tính</label>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($attributes as $attr)
                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase w-16 shrink-0">{{ $attr->name }}</span>
                            <select name="attribute_values[]" class="edit-attr flex-1 bg-white border border-slate-200 rounded-lg py-2 px-3 text-[11px] font-bold outline-none" data-attr-id="{{ $attr->id }}">
                                <option value="">-- CHỌN --</option>
                                @foreach($attr->values as $val)
                                <option value="{{ $val->id }}">{{ $val->value }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Thông số riêng</label>
                    <textarea name="specifications" id="edit_specifications" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-[12px] font-medium text-slate-700 outline-none focus:ring-4 focus:ring-indigo-100"></textarea>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-24 h-24 rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 shrink-0">
                        <img id="edit_preview" src="" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 space-y-2">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase tracking-widest">Đổi hình ảnh</label>
                        <input type="file" name="variant_image" onchange="document.getElementById('edit_preview').src = window.URL.createObjectURL(this.files[0])" class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 cursor-pointer">
                    </div>
                </div>

                <div class="pt-4 flex gap-4">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-4 bg-slate-100 text-slate-600 rounded-2xl text-[12px] font-bold uppercase tracking-widest hover:bg-slate-200 transition-all">Hủy</button>
                    <button type="submit" class="flex-1 py-4 bg-indigo-600 text-white rounded-2xl text-[12px] font-bold uppercase tracking-widest hover:bg-black transition-all shadow-xl shadow-indigo-100">Cập nhật ngay</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewVariantImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('variant-preview');
                const placeholder = document.getElementById('variant-placeholder');
                const overlay = document.getElementById('variant-overlay');
                
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                overlay.classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openEditModal(variant, attributeValueIds) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        
        form.action = `/admin/products/variants/${variant.id}`;
        
        document.getElementById('edit_sku').value = variant.sku;
        document.getElementById('edit_stock').value = variant.stock;
        document.getElementById('edit_purchase_price').value = variant.purchase_price;
        document.getElementById('edit_price').value = variant.price;
        document.getElementById('edit_sale_price').value = variant.sale_price || '';
        document.getElementById('edit_specifications').value = variant.specifications || '';
        
        if (variant.variant_image) {
            document.getElementById('edit_preview').src = '/storage/' + variant.variant_image;
        } else {
            document.getElementById('edit_preview').src = 'https://placehold.co/100x100?text=No+Image';
        }

        // Reset selects
        document.querySelectorAll('.edit-attr').forEach(select => {
            select.value = "";
            const options = Array.from(select.options);
            attributeValueIds.forEach(id => {
                if (options.some(opt => opt.value == id)) {
                    select.value = id;
                }
            });
        });

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
<style>
    .text-glow-indigo { text-shadow: 0 0 15px rgba(99, 102, 241, 0.2); }
</style>
@endpush
@endsection
