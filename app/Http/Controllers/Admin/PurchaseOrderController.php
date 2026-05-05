<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\ProductVariant;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $purchaseOrders = $query->paginate(15)->withQueryString();
        $suppliers = Supplier::all();

        return view('admin.purchase_orders.index', compact('purchaseOrders', 'suppliers'));
    }

    public function exportCsv(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $orders = $query->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="purchase_orders_export_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM
            
            fputcsv($file, ['ID', 'Mã Đơn Nhập', 'Nhà cung cấp', 'Tổng tiền', 'Trạng thái', 'Ngày nhập']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->po_code,
                    $order->supplier->name ?? 'N/A',
                    $order->total_amount,
                    $order->status,
                    $order->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    protected function buildFilterQuery(Request $request)
    {
        $query = PurchaseOrder::with('supplier')->latest();

        if ($request->filled('search')) {
            $query->where('po_code', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return $query;
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $variants = ProductVariant::with('product')->get();
        return view('admin.purchase_orders.create', compact('suppliers', 'variants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'po_code' => 'required|unique:purchase_orders,po_code',
            'items' => 'required|array',
        ]);

        DB::transaction(function() use ($request) {
            $totalAmount = 0;
            foreach ($request->items as $item) {
                $totalAmount += $item['quantity'] * $item['import_price'];
            }

            $po = PurchaseOrder::create([
                'supplier_id' => $request->supplier_id,
                'po_code' => $request->po_code,
                'total_amount' => $totalAmount,
                'status' => 'completed',
            ]);

            foreach ($request->items as $item) {
                $po->details()->create([
                    'variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'import_price' => $item['import_price'],
                ]);

                $variant = ProductVariant::find($item['variant_id']);
                $variant->increment('stock', $item['quantity']);

                StockLog::create([
                    'variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'type' => 'in',
                    'remaining_stock' => $variant->stock,
                    'note' => 'Nhập hàng từ đơn #' . $po->po_code,
                    'reference_id' => $po->id,
                ]);
            }
        });

        return redirect()->route('admin.purchase_orders.index')->with('success', 'Tạo đơn nhập hàng và cập nhật kho thành công.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'details.variant.product']);
        return view('admin.purchase_orders.show', compact('purchaseOrder'));
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();
        return redirect()->route('admin.purchase_orders.index')->with('success', 'Đã xóa đơn nhập hàng.');
    }
}
