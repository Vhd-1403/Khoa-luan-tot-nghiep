@extends('admin.layouts.app')

@section('title', 'Bảng điều khiển')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight text-indigo-600">Tổng quan hệ thống</h1>
        <p class="text-[13px] text-slate-500 font-medium mt-1 uppercase tracking-wider">Theo dõi xu hướng kinh doanh & hiệu suất vận hành.</p>
    </div>
    <div class="hidden md:flex items-center gap-3">
        <div class="px-4 py-2 bg-white rounded-xl border border-slate-200 shadow-sm text-[12px] font-bold text-slate-700 flex items-center gap-2">
            <i class="far fa-calendar-alt text-indigo-500"></i>
            {{ now()->format('d/m/Y') }}
        </div>
    </div>
</div>

<!-- Key Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
    <!-- Revenue -->
    <div class="bg-white rounded-2xl p-4 md:p-6 border border-slate-200 shadow-sm hover:shadow-md transition-all group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <i class="fas fa-coins text-xl"></i>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Doanh thu {{ \Carbon\Carbon::createFromFormat('Y-m', $stats['selected_period'])->format('m/Y') }}</span>
                <div class="flex items-center justify-end gap-1 mt-1">
                    @if($stats['revenue_growth'] >= 0)
                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded-lg">
                            <i class="fas fa-caret-up mr-0.5"></i>{{ number_format($stats['revenue_growth'], 1) }}%
                        </span>
                    @else
                        <span class="text-[11px] font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded-lg">
                            <i class="fas fa-caret-down mr-0.5"></i>{{ number_format(abs($stats['revenue_growth']), 1) }}%
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['this_month_revenue'] ?? 0, 0, ',', '.') }}đ</div>
        <div class="mt-2 text-[11px] text-slate-400 font-medium">Toàn thời gian: {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}đ</div>
    </div>

    <!-- Orders -->
    <div class="bg-white rounded-2xl p-4 md:p-6 border border-slate-200 shadow-sm hover:shadow-md transition-all group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 border border-blue-100 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-shopping-basket text-xl"></i>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Đơn hàng {{ \Carbon\Carbon::createFromFormat('Y-m', $stats['selected_period'])->format('m/Y') }}</span>
                <div class="flex items-center justify-end gap-1 mt-1">
                    @if($stats['orders_growth'] >= 0)
                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded-lg">
                            <i class="fas fa-caret-up mr-0.5"></i>{{ number_format($stats['orders_growth'], 1) }}%
                        </span>
                    @else
                        <span class="text-[11px] font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded-lg">
                            <i class="fas fa-caret-down mr-0.5"></i>{{ number_format(abs($stats['orders_growth']), 1) }}%
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['this_month_orders'] ?? 0, 0, ',', '.') }}</div>
        <div class="mt-2 text-[11px] font-bold text-blue-600 flex items-center gap-1">
            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
            {{ $stats['pending_orders'] ?? 0 }} đơn đang chờ xử lý
        </div>
    </div>

    <!-- Products -->
    <div class="bg-white rounded-2xl p-4 md:p-6 border border-slate-200 shadow-sm hover:shadow-md transition-all group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 border border-emerald-100 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <i class="fas fa-box-open text-xl"></i>
            </div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Kho hàng</span>
        </div>
        <div class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['total_products'] ?? 0, 0, ',', '.') }}</div>
        <div class="mt-2 text-[11px] text-slate-400 font-medium italic">Sản phẩm hiện có trên hệ thống</div>
    </div>

    <!-- Users -->
    <div class="bg-white rounded-2xl p-4 md:p-6 border border-slate-200 shadow-sm hover:shadow-md transition-all group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 border border-amber-100 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                <i class="fas fa-users text-xl"></i>
            </div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Khách hàng</span>
        </div>
        <div class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['total_users'] ?? 0, 0, ',', '.') }}</div>
        <div class="mt-2 text-[11px] text-amber-600 font-bold hover:underline cursor-pointer">
            <i class="fas fa-user-plus mr-1"></i>Xem danh sách người dùng
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Revenue Chart -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 line-chart-container">
        <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight flex items-center gap-2">
                <i class="fas fa-chart-line text-indigo-500"></i>
                Biểu đồ doanh thu
            </h3>
            
            <form action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center gap-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest hidden sm:inline">Thời gian:</span>
                <select name="period" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-[12px] font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
                    @foreach($stats['filter_months'] as $month)
                        <option value="{{ $month['value'] }}" {{ $stats['selected_period'] == $month['value'] ? 'selected' : '' }}>
                            {{ $month['label'] }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="h-[300px]">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Order Status Chart -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight mb-6 flex items-center gap-2">
            <i class="fas fa-chart-pie text-indigo-500"></i>
            Tỷ lệ trạng thái đơn hàng
        </h3>
        <div class="h-[300px] flex items-center justify-center">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Top Selling Products -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-tight flex items-center gap-2">
                <i class="fas fa-fire text-orange-500"></i>
                Sản phẩm bán chạy nhất
            </h2>
            <a href="{{ route('admin.products.index') }}" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 transition-colors uppercase tracking-wider">Tất cả sản phẩm</a>
        </div>
        <div class="overflow-x-auto flex-1">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sản phẩm</th>
                        <th class="px-6 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">Số lượng bán</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tổng doanh thu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($stats['top_products'] ?? [] as $product)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                @if($product->thumbnail)
                                <img src="{{ asset('storage/' . $product->thumbnail) }}" class="w-10 h-10 rounded-lg object-cover border border-slate-100" alt="{{ $product->name }}">
                                @else
                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400">
                                    <i class="fas fa-image text-xs"></i>
                                </div>
                                @endif
                                <span class="text-[13px] font-bold text-slate-800 line-clamp-1 max-w-[200px]">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[11px] font-bold">
                                {{ number_format($product->total_qty) }} sp
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-[13px] font-bold text-slate-900 italic">
                            {{ number_format($product->total_revenue, 0, ',', '.') }}đ
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center text-slate-400 text-[13px] font-medium italic">Chưa có dữ liệu bán hàng.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Customers & Recent -->
    <div class="space-y-6">
        <!-- Top Customers -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-tight mb-5 flex items-center gap-2">
                <i class="fas fa-crown text-amber-400"></i>
                Khách hàng tiêu biểu
            </h3>
            <div class="space-y-4">
                @forelse($stats['top_customers'] ?? [] as $customer)
                <div class="flex items-center justify-between p-3 rounded-xl border border-slate-50 hover:border-indigo-100 hover:bg-slate-50 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-xs uppercase overflow-hidden">
                            @if($customer->user && $customer->user->avatar)
                            <img src="{{ asset('storage/' . $customer->user->avatar) }}" class="w-full h-full object-cover">
                            @else
                            {{ substr($customer->user->name ?? '?', 0, 1) }}
                            @endif
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[12px] font-bold text-slate-800 truncate max-w-[120px]">{{ $customer->user->name ?? 'Người dùng xóa' }}</span>
                            <span class="text-[10px] text-slate-400 font-medium">{{ $customer->total_orders }} đơn hàng</span>
                        </div>
                    </div>
                    <span class="text-[12px] font-extrabold text-slate-900">{{ number_format($customer->total_spent / 1000000, 1) }}M</span>
                </div>
                @empty
                <div class="text-center py-4 text-slate-400 text-xs italic">Chưa có khách hàng mua sắm.</div>
                @endforelse
            </div>
        </div>

        <!-- System Summary -->
        <div class="bg-slate-900 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden group">
            <div class="relative z-10">
                <h3 class="text-sm font-bold mb-4 uppercase tracking-widest text-indigo-400">Dữ liệu khác</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center text-[12px]">
                        <span class="text-slate-400">Danh mục</span>
                        <span class="font-bold">{{ $stats['total_categories'] }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[12px]">
                        <span class="text-slate-400">Thương hiệu</span>
                        <span class="font-bold">{{ $stats['total_brands'] }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[12px]">
                        <span class="text-slate-400">Tin tức Blog</span>
                        <span class="font-bold">{{ $stats['total_blogs'] }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[12px]">
                        <span class="text-slate-400">Liên hệ chưa đọc</span>
                        <span class="font-bold text-rose-400">{{ $stats['unread_contacts'] }}</span>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('admin.purchase_orders.create') }}" class="flex items-center justify-center gap-2 w-full bg-white/10 hover:bg-white/20 text-white font-bold py-3 rounded-xl text-[11px] transition-all border border-white/20">
                        <i class="fas fa-plus"></i> NHẬP HÀNG NGAY
                    </a>
                </div>
            </div>
            <div class="absolute -right-4 -bottom-4 text-white/5 text-7xl transform rotate-12">
                <i class="fas fa-rocket"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions (Full width under) -->
<div class="mt-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-tight">Giao dịch mới nhất</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-[11px] font-bold text-indigo-600 uppercase">Xem báo cáo chi tiết &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Mã đơn</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Khách hàng</th>
                    <th class="px-6 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">Trạng thái</th>
                    <th class="px-6 py-4 text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">Ngày đặt</th>
                    <th class="px-6 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tổng tiền</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($stats['recent_orders'] ?? [] as $order)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap font-bold text-indigo-600 text-[13px]">#{{ $order->order_code }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-[13px] font-semibold text-slate-700">{{ $order->customer_name ?? ($order->user->name ?? 'Khách vãng lai') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @php
                            $status_colors = [
                                'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                'processing' => 'bg-blue-50 text-blue-600 border-blue-100',
                                'shipped' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
                                'delivered' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                'cancelled' => 'bg-rose-50 text-rose-600 border-rose-100',
                            ];
                            $status_labels = [
                                'pending' => 'Đang chờ',
                                'processing' => 'Xử lý',
                                'shipped' => 'Đang giao',
                                'delivered' => 'Thành công',
                                'cancelled' => 'Đã hủy',
                            ];
                        @endphp
                        <span class="px-2.5 py-1 rounded-full border text-[10px] font-bold uppercase {{ $status_colors[$order->status] ?? 'bg-slate-50' }}">
                            {{ $status_labels[$order->status] ?? $order->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-[12px] text-slate-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-[13px] font-bold text-slate-900">{{ number_format($order->final_amount, 0, ',', '.') }}đ</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">Không có dữ liệu đơn hàng.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Revenue Line Chart ---
        const revenueChartCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueData = @json($stats['revenue_chart_data']);
        
        const labels = revenueData.map(item => {
            const date = new Date(item.date);
            return date.toLocaleDateString('vi-VN', { day: '2-digit', month: '2-digit' });
        });
        const totals = revenueData.map(item => item.total);

        new Chart(revenueChartCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Doanh thu (đ)',
                    data: totals,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: { family: 'Inter', size: 12 },
                        bodyFont: { family: 'Inter', size: 13, weight: 'bold' },
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function(context) {
                                return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.raw) + 'đ';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#f1f5f9' },
                        ticks: { font: { family: 'Inter', size: 10 }, color: '#94a3b8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 10 }, color: '#94a3b8' }
                    }
                }
            }
        });

        // --- Status Pie Chart ---
        const statusChartCtx = document.getElementById('statusChart').getContext('2d');
        const statusDataRaw = @json($stats['order_status_counts']);
        
        const labelsMap = {
            'pending': 'Đang chờ',
            'processing': 'Xử lý',
            'shipped': 'Đang giao',
            'delivered': 'Thành công',
            'cancelled': 'Đã hủy'
        };
        const colorsMap = {
            'pending': '#f59e0b',
            'processing': '#3b82f6',
            'shipped': '#6366f1',
            'delivered': '#10b981',
            'cancelled': '#f43f5e'
        };

        const statusLabels = statusDataRaw.map(item => labelsMap[item.status] || item.status);
        const statusCounts = statusDataRaw.map(item => item.count);
        const statusColors = statusDataRaw.map(item => colorsMap[item.status] || '#cbd5e1');

        new Chart(statusChartCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusCounts,
                    backgroundColor: statusColors,
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { family: 'Inter', size: 11, weight: '600' }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
