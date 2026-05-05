<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StockLogController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $logs = $query->paginate(20)->withQueryString();
        
        return view('admin.stock_logs.index', compact('logs'));
    }

    public function exportCsv(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $logs = $query->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="stock_logs_export_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM
            
            fputcsv($file, ['ID', 'Loại', 'Sản phẩm', 'SKU', 'Thay đổi', 'Tồn cuối', 'Ngày ghi', 'Ghi chú']);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->type == 'in' ? 'Nhập' : 'Xuất',
                    $log->variant->product->name ?? 'N/A',
                    $log->variant->sku ?? 'N/A',
                    ($log->type == 'in' ? '+' : '-') . $log->quantity,
                    $log->remaining_stock,
                    $log->created_at->format('d/m/Y H:i'),
                    $log->note,
                ]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    protected function buildFilterQuery(Request $request)
    {
        $query = StockLog::with(['variant.product', 'variant.attributeValues.attribute'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $query->whereHas('variant.product', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        return $query;
    }
}
