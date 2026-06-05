<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Sales Data
        $salesData = $this->getSalesData();

        // Top Products
        $topProducts = Order::join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.subtotal) as total_revenue'))
            ->whereMonth('orders.created_at', Carbon::now()->month)
            ->groupBy('order_items.product_name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Customer Statistics
        $customerStats = [
            'new_customers' => User::where('role', 'customer')
                ->whereMonth('created_at', Carbon::now()->month)
                ->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'repeat_customers' => User::where('role', 'customer')
                ->whereHas('orders', function($q) {
                    $q->where('status', 'paid');
                })
                ->count()
        ];

        // Category Performance
        $categoryPerformance = Product::select('category', DB::raw('COUNT(*) as total_products'))
            ->groupBy('category')
            ->get();

        // Monthly Revenue Chart
        $monthlyRevenue = Order::where('status', 'paid')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(total_amount) as revenue'))
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Daily Visitors (simulated)
        $dailyVisitors = $this->getDailyVisitors();

        return view('admin.analytics.index', compact('salesData', 'topProducts', 'customerStats',
            'categoryPerformance', 'monthlyRevenue', 'dailyVisitors'));
    }

    private function getSalesData()
    {
        return [
            'today' => Order::whereDate('created_at', Carbon::today())->sum('total_amount'),
            'week' => Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total_amount'),
            'month' => Order::whereMonth('created_at', Carbon::now()->month)->sum('total_amount'),
            'year' => Order::whereYear('created_at', Carbon::now()->year)->sum('total_amount'),
        ];
    }

    private function getDailyVisitors()
    {
        // Simulate visitor data - in production, integrate with analytics service
        $visitors = [];
        for ($i = 6; $i >= 0; $i--) {
            $visitors[Carbon::now()->subDays($i)->format('D')] = rand(50, 200);
        }
        return $visitors;
    }

    public function exportReport(Request $request)
    {
        $type = $request->get('type', 'sales');

        switch($type) {
            case 'sales':
                $data = Order::with('items')->where('status', 'paid')->get();
                break;
            case 'products':
                $data = Product::withCount('orderItems')->get();
                break;
            case 'customers':
                $data = User::where('role', 'customer')->withCount('orders')->get();
                break;
            default:
                $data = [];
        }

        $fileName = "report_{$type}_" . Carbon::now()->format('Y-m-d') . ".csv";

        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, array_keys((array)$data->first()));

        foreach ($data as $row) {
            fputcsv($handle, (array)$row);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->withHeaders([
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename={$fileName}",
            ]);
    }
}
