<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product, ActivityLog};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Notification;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $now   = Carbon::now();
        $start = $now->copy()->startOfMonth();
        $last  = $now->copy()->subMonth();

        // Stat cards
        $revenueThisMonth = Order::where('status', 'completed')
            ->whereBetween('created_at', [$start, $now])
            ->sum('total_price');

        $revenueLastMonth = Order::where('status', 'completed')
            ->whereBetween('created_at', [$last->copy()->startOfMonth(), $last->copy()->endOfMonth()])
            ->sum('total_price');

        $revenueGrowth = $revenueLastMonth > 0
            ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1)
            : 0;

        $ordersTotal      = Order::whereIn('status', ['processing', 'shipped', 'pending'])->count();
        $ordersLastMonth  = Order::where('status', 'completed')
            ->whereBetween('created_at', [$last->copy()->startOfMonth(), $last->copy()->endOfMonth()])
            ->count();
        $ordersThisMonth  = Order::where('status', 'completed')
            ->whereBetween('created_at', [$start, $now])->count();
        $ordersGrowth = $ordersLastMonth > 0
            ? round((($ordersThisMonth - $ordersLastMonth) / $ordersLastMonth) * 100, 1)
            : 0;

        $strawAvailable = Product::sum('stock');
        $strawTrend     = rand(-5, 12); // Ganti dengan log nyata jika ada

        $customers = User::where('role', 'user')->count();

        $newCustomers = User::where('role', 'user') ->whereMonth('created_at', $now->month) ->count();

        $stats = [
            'revenue'         => $revenueThisMonth,
            'revenue_growth'  => $revenueGrowth,
            'orders_total'    => $ordersTotal,
            'orders_growth'   => $ordersGrowth,
            'straw_available' => $strawAvailable,
            'straw_trend'     => $strawTrend,
            'customers'       => $customers,
            'new_customers'   => $newCustomers,
        ];

        // Pesanan terbaru
        $recentOrders = Order::with(['user', 'product'])->latest()->take(6)->get();

        // Penjualan per kategori
        $categoryData = Order::join('products', 'orders.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(orders.total_price) as total'))
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$start, $now])
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->take(5)->get();

        $totalCatRevenue = $categoryData->sum('total') ?: 1;
        $colors          = ['blue', 'cyan', 'green', 'amber', 'red'];
        $salesByCategory = $categoryData->map(fn($item, $idx) => [
            'name'       => $item->name,
            'percentage' => round(($item->total / $totalCatRevenue) * 100),
            'color'      => $colors[$idx] ?? 'blue',
        ]);

        // Grafik mingguan
        $weeklyLabels = [];
        $weeklyData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $day            = $now->copy()->subDays($i);
            $weeklyLabels[] = $day->isoFormat('ddd');
            $weeklyData[]   = Order::where('status', 'completed')
                ->whereDate('created_at', $day->toDateString())
                ->sum('total_price');
        }

        // Stok kritis 
        $criticalStock = Product::where('stock', '<', 100)->orderBy('stock')->take(4)->get();

        // Top pelanggan 
        $topCustomers = User::withCount('orders')->orderByDesc('orders_count')->take(5)->get();

        // Aktivitas terkini 
        $activities    = ActivityLog::latest()->take(6)->get();
        $pendingOrders = Order::where('status', 'pending')->count();
        $lowStock      = Product::where('stock', '<', 100)->count();

        return view('admin.dashboard.index', compact(
            'stats', 'recentOrders', 'salesByCategory',
            'weeklyLabels', 'weeklyData', 'criticalStock',
            'topCustomers', 'activities', 'pendingOrders', 'lowStock'
        ));




$notifications = Notification::latest()->take(10)->get();

    return view('admin.dashboard', compact('notifications'));



    }




    
}