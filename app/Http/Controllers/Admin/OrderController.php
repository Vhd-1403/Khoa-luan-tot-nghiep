<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->buildFilterQuery($request);

        $orders = $query->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function exportCsv(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $orders = $query->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="orders_export_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Excel UTF-8
            
            fputcsv($file, ['ID', 'Mã Đơn', 'Khách hàng', 'Email', 'Tổng tiền', 'Giảm giá', 'Thành tiền', 'Trạng thái', 'Ngày đặt']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->order_code,
                    $order->user->name ?? 'N/A',
                    $order->user->email ?? 'N/A',
                    $order->total_amount,
                    $order->discount_amount,
                    $order->final_amount,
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
        $query = Order::with('user')->latest();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($uq) use ($request) {
                      $uq->where('name', 'like', '%' . $request->search . '%')
                         ->orWhere('email', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('price_min')) {
            $query->where('final_amount', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('final_amount', '<=', $request->price_max);
        }

        return $query;
    }

    public function show(Order $order)
    {
        $order->load(['user', 'details.variant.product', 'coupon']);
        $settings = \App\Models\Setting::pluck('key_value', 'key_name');
        return view('admin.orders.show', compact('order', 'settings'));
    }

    public function edit(Order $order)
    {
        return redirect()->route('admin.orders.show', $order);
    }

    public function print(Order $order)
    {
        $order->load(['user', 'details.variant.product', 'coupon']);
        $settings = \App\Models\Setting::pluck('key_value', 'key_name');
        return view('admin.orders.print', compact('order', 'settings'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'nullable|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:unpaid,paid,partially_paid',
        ]);
        
        $order->update($request->only(['status', 'payment_status']));
        return back()->with('success', 'Cập nhật thông tin đơn hàng thành công.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Xóa đơn hàng thành công.');
    }
}
