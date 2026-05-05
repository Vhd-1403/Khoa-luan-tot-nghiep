@extends('admin.layouts.app')

@section('title', 'Tạo phiếu nhập kho mới')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Lập đơn nhập hàng</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1">Khởi tạo quy trình nhập kho sản phẩm, cập nhật số lượng tồn kho hệ thống.</p>
    </div>
    <a href="{{ route('admin.purchase_orders.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm text-[13px] font-bold text-slate-600 hover:text-indigo-600 transition-colors uppercase tracking-tight">
        <i class="fas fa-arrow-left mr-2 font-black italic"></i> Quay lại
    </a>
</div>

<form action="{{ route('admin.purchase_orders.store') }}" method="POST" id="po-form">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 md:gap-8">
        <!-- Sidebar: Info & Total -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 space-y-6">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-4 italic">
                        <i class="fas fa-file-contract text-indigo-500 text-sm"></i>
                        <h3 class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none">Thông số chứng từ</h3>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="space-y-1.5 focus-within:ring-2 focus-within:ring-indigo-100 rounded-xl transition-all">
                            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nhà cung cấp</label>
                            <select name="supplier_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-[13px] font-bold text-slate-800 focus:border-indigo-500 outline-none cursor-pointer appearance-none" required>
                                <option value="">--- Chọn đối tác ---</option>
                                @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Mã phiếu PO</label>
                            <input type="text" name="po_code" value="PO-{{ strtoupper(Str::random(6)) }}" 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-[13px] font-bold text-indigo-600 font-mono focus:border-indigo-500 outline-none uppercase tracking-wider" required>
                        </div>

                        <div class="pt-6 border-t border-slate-100 italic">
                            <div class="text-[10px] font-bold text-slate-400 mb-2 tracking-widest uppercase ml-1">Tổng tiền thanh toán</div>
                            <div class="text-3xl font-black text-slate-900 tracking-tighter font-mono" id="grand-total">0đ</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-2xl tracking-widest uppercase text-sm hover:bg-black transition-all shadow-lg shadow-slate-200 active:scale-95 flex items-center justify-center gap-3 italic">
                <i class="fas fa-check-double text-indigo-400"></i> XÁC NHẬN NHẬP KHO
            </button>
        </div>

        <!-- Main Content: Products Manifest -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-4 md:px-8 py-5 bg-slate-50/50 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 italic">
                    <h2 class="text-[14px] font-extrabold text-slate-800 uppercase tracking-tight leading-none">Danh mục sản phẩm nhập</h2>
                    <button type="button" onclick="addItem()" class="w-full sm:w-auto px-5 py-2.5 bg-indigo-600 text-white text-[11px] font-bold rounded-xl uppercase tracking-widest hover:bg-black transition-all shadow-md flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i> Thêm sản phẩm
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full" id="items-table">
                        <thead class="bg-slate-50/30">
                            <tr>
                                <th class="px-4 md:px-8 py-4 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Sản phẩm</th>
                                <th class="px-2 md:px-4 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest w-20 md:w-28">SL</th>
                                <th class="hidden sm:table-cell px-4 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest w-40">Giá nhập (đ)</th>
                                <th class="hidden sm:table-cell px-8 py-4 text-right text-[11px] font-bold text-slate-400 uppercase tracking-widest w-40">Thành tiền</th>
                                <th class="px-2 md:px-4 py-4 w-12"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <!-- Rows added via JS -->
                        </tbody>
                    </table>
                </div>
                
                <div id="empty-state" class="py-24 text-center flex flex-col items-center justify-center gap-4 bg-slate-50/20">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center border border-slate-200 shadow-inner">
                        <i class="fas fa-layer-group text-slate-300 text-2xl"></i>
                    </div>
                    <p class="text-[12px] font-bold text-slate-400 uppercase tracking-widest italic">Chưa có thông tin sản phẩm nhập kho</p>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    let rowCount = 0;
    const variants = @json($variants);

    function addItem() {
        document.getElementById('empty-state').classList.add('hidden');
        const tbody = document.querySelector('#items-table tbody');
        const rowId = rowCount++;
        
        const tr = document.createElement('tr');
        tr.id = `row-${rowId}`;
        tr.className = "hover:bg-slate-50/50 transition-colors group";
        tr.innerHTML = `
            <td class="px-4 md:px-8 py-4">
                <select name="items[${rowId}][variant_id]" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-[13px] font-bold text-slate-800 focus:ring-4 focus:ring-indigo-100 outline-none appearance-none cursor-pointer" required onchange="updateTotal()">
                    <option value="">--- Chọn biến thể ---</option>
                    ${variants.map(v => `<option value="${v.id}">${v.product.name} [${v.sku}]</option>`).join('')}
                </select>
                <div class="sm:hidden mt-2 grid grid-cols-2 gap-2">
                    <input type="number" name="items[${rowId}][import_price_mobile]" placeholder="Giá nhập" class="w-full bg-white border border-slate-200 rounded-lg px-2 py-2 text-[12px] font-bold text-indigo-600 outline-none" oninput="syncAndTotal(${rowId})">
                    <div class="flex items-center justify-end text-[12px] font-extrabold text-slate-900 font-mono item-total-mobile italic">0đ</div>
                </div>
            </td>
            <td class="px-2 md:px-4 py-4 text-center">
                <input type="number" name="items[${rowId}][quantity]" value="1" min="1" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-2 md:px-3 py-3 text-[14px] font-bold text-slate-900 text-center focus:ring-4 focus:ring-indigo-100 outline-none" required oninput="updateTotal()">
            </td>
            <td class="hidden sm:table-cell px-4 py-4 text-center">
                <input type="number" name="items[${rowId}][import_price]" value="0" min="0" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-3 text-[14px] font-bold text-indigo-600 text-center focus:ring-4 focus:ring-indigo-100 outline-none" required oninput="updateTotal()">
            </td>
            <td class="hidden sm:table-cell px-8 py-4 text-right">
                <div class="text-[14px] font-extrabold text-slate-900 font-mono item-total italic">0đ</div>
            </td>
            <td class="px-2 md:px-4 py-4 text-center">
                <button type="button" onclick="removeRow(${rowId})" class="w-8 h-8 md:w-9 md:h-9 rounded-lg flex items-center justify-center text-slate-300 hover:bg-rose-50 hover:text-rose-600 transition-colors border border-transparent hover:border-rose-100">
                    <i class="fas fa-trash-can text-sm"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    function syncAndTotal(id) {
        const mobileInput = document.querySelector(`input[name="items[${id}][import_price_mobile]"]`);
        const desktopInput = document.querySelector(`input[name="items[${id}][import_price]"]`);
        if (mobileInput && desktopInput) desktopInput.value = mobileInput.value;
        updateTotal();
    }

    function removeRow(id) {
        document.getElementById(`row-${id}`).remove();
        updateTotal();
        if (document.querySelectorAll('#items-table tbody tr').length === 0) {
            document.getElementById('empty-state').classList.remove('hidden');
        }
    }

    function updateTotal() {
        let grandTotal = 0;
        document.querySelectorAll('#items-table tbody tr').forEach(tr => {
            const qtyInput = tr.querySelector('input[name*="[quantity]"]');
            const priceInput = tr.querySelector('input[name*="[import_price]"]');
            if (qtyInput && priceInput) {
                const qty = qtyInput.value || 0;
                const price = priceInput.value || 0;
                const total = qty * price;
                const totalFormatted = total.toLocaleString('de-DE') + 'đ';
                const desktopTotal = tr.querySelector('.item-total');
                const mobileTotal = tr.querySelector('.item-total-mobile');
                if (desktopTotal) desktopTotal.innerText = totalFormatted;
                if (mobileTotal) mobileTotal.innerText = totalFormatted;
                grandTotal += total;
            }
        });
        document.getElementById('grand-total').innerText = grandTotal.toLocaleString('de-DE') + 'đ';
    }

    // Initialize first row
    window.addEventListener('load', addItem);
</script>

<style>
    /* Premium number input styling */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>
@endsection
