<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product, User};
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;


class ReportController extends Controller
{
    public function index()
    {
        $year = now()->year;

        $months = [];
        $chartLabels = [];
        $chartRevenue = [];
        $chartOrders = [];

        for ($m = 1; $m <= 12; $m++) {

            $monthName = Carbon::create($year, $m)->isoFormat('MMM');

            $revenue = Order::where('status', 'completed')
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->sum('total_price');

            $orders = Order::where('status', 'completed')
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->count();

            $months[] = [
                'month' => $monthName,
                'revenue' => $revenue,
                'orders' => $orders,
            ];

            $chartLabels[] = $monthName;
            $chartRevenue[] = $revenue;
            $chartOrders[] = $orders;
        }

        $summary = [
            'total_revenue'   => Order::where('status', 'completed')->sum('total_price'),
            'total_orders'    => Order::count(),
            'total_products'  => Product::count(),
            'total_users' => User::count(),
        ];

        return view('admin.reports.index', compact(
            'months',
            'summary',
            'year',
            'chartLabels',
            'chartRevenue',
            'chartOrders'
        ));
    }

     public function export()
    {
        return Excel::download(new ReportExport, 'laporan-penjualan.xlsx');
    }
}