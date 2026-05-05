<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Review;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Lấy tháng/năm từ request hoặc mặc định là tháng hiện tại
        $selectedPeriod = $request->input('period', Carbon::now()->format('Y-m'));
        $carbonPeriod = Carbon::createFromFormat('Y-m', $selectedPeriod);
        $selectedMonth = $carbonPeriod->month;
        $selectedYear = $carbonPeriod->year;

        // Tạo danh sách 12 tháng gần nhất để hiển thị trong dropdown
        $filter_months = [];
        for ($i = 0; $i < 12; $i++) {
            $m = Carbon::now()->subMonths($i);
            $filter_months[] = [
                'value' => $m->format('Y-m'),
                'label' => "Tháng " . $m->format('m/Y')
            ];
        }
        // Thống kê cơ bản
        $basic_stats = [
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('final_amount'), 
            'total_products' => Product::count(),
            'total_users' => User::count(),
            'pending_orders' => Order::where('status', 'pending')->count(), 
            'total_categories' => Category::count(),
            'total_brands' => Brand::count(),
            'total_blogs' => Blog::count(),
            'unread_contacts' => Contact::where('is_read', 0)->count(),
            'pending_reviews' => Review::count(),
            'total_suppliers' => Supplier::count(),
        ];

        // Doanh thu tháng được chọn và tháng trước đó để tính tăng trưởng
        $thisMonthRevenue = Order::where('status', 'delivered')
            ->whereMonth('created_at', $selectedMonth)
            ->whereYear('created_at', $selectedYear)
            ->sum('final_amount');
            
        $previousMonthCarbon = (clone $carbonPeriod)->subMonth();
        $lastMonthRevenue = Order::where('status', 'delivered')
            ->whereMonth('created_at', $previousMonthCarbon->month)
            ->whereYear('created_at', $previousMonthCarbon->year)
            ->sum('final_amount');
            
        $revenueGrowth = $lastMonthRevenue > 0 
            ? (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 
            : ($thisMonthRevenue > 0 ? 100 : 0);

        // Đơn hàng tháng được chọn và tháng trước đó
        $thisMonthOrders = Order::whereMonth('created_at', $selectedMonth)
            ->whereYear('created_at', $selectedYear)
            ->count();
            
        $lastMonthOrders = Order::whereMonth('created_at', $previousMonthCarbon->month)
            ->whereYear('created_at', $previousMonthCarbon->year)
            ->count();
            
        $ordersGrowth = $lastMonthOrders > 0 
            ? (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100 
            : ($thisMonthOrders > 0 ? 100 : 0);

        // Dữ liệu biểu đồ doanh thu từng ngày trong tháng được chọn
        $revenue_chart_data = Order::where('status', 'delivered')
            ->whereMonth('created_at', $selectedMonth)
            ->whereYear('created_at', $selectedYear)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(final_amount) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Phân bổ trạng thái đơn hàng
        $order_status_counts = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Top 5 sản phẩm bán chạy nhất
        $top_products = DB::table('order_items')
            ->join('product_variants', 'order_items.variant_id', '=', 'product_variants.id')
            ->join('products', 'product_variants.product_id', '=', 'products.id')
            ->select(
                'products.name', 
                'products.thumbnail',
                DB::raw('SUM(order_items.quantity) as total_qty'), 
                DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.thumbnail')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Top 5 khách hàng chi tiêu nhiều nhất (chỉ lấy đơn đã giao)
        $top_customers = Order::where('status', 'delivered')
            ->whereNotNull('user_id')
            ->select(
                'user_id', 
                DB::raw('SUM(final_amount) as total_spent'), 
                DB::raw('count(*) as total_orders')
            )
            ->with(['user' => function($query) {
                $query->select('id', 'name', 'email', 'avatar');
            }])
            ->groupBy('user_id')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get();

        $stats = array_merge($basic_stats, [
            'recent_orders' => Order::with('user')->latest()->take(5)->get(),
            'revenue_chart_data' => $revenue_chart_data,
            'order_status_counts' => $order_status_counts,
            'top_products' => $top_products,
            'top_customers' => $top_customers,
            'revenue_growth' => $revenueGrowth,
            'orders_growth' => $ordersGrowth,
            'this_month_revenue' => $thisMonthRevenue,
            'this_month_orders' => $thisMonthOrders,
            'selected_period' => $selectedPeriod,
            'filter_months' => $filter_months,
        ]);

        return view('admin.dashboard', compact('stats'));
    }
}
