<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', '30');
        $startDate = now()->subDays((int) $period);

        $totalRevenue = Order::query()
            ->where('created_at', '>=', $startDate)
            ->whereIn('status', ['paid', 'shipped', 'completed'])
            ->sum('total_price');

        $totalOrders = Order::query()
            ->where('created_at', '>=', $startDate)
            ->count();

        $completedOrders = Order::query()
            ->where('created_at', '>=', $startDate)
            ->where('status', 'completed')
            ->count();

        $pendingOrders = Order::query()
            ->where('created_at', '>=', $startDate)
            ->where('status', 'pending')
            ->count();

        $cancelledOrders = Order::query()
            ->where('created_at', '>=', $startDate)
            ->where('status', 'cancelled')
            ->count();

        $newCustomers = User::query()
            ->where('created_at', '>=', $startDate)
            ->where('role', 'customer')
            ->count();

        $dailySales = Order::query()
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_price) as total'),
                DB::raw('COUNT(*) as orders')
            )
            ->where('created_at', '>=', $startDate)
            ->whereIn('status', ['paid', 'shipped', 'completed'])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        $topProducts = Product::query()
            ->select('products.*', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', $startDate)
            ->whereIn('orders.status', ['paid', 'shipped', 'completed'])
            ->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        $salesByCategory = Category::query()
            ->select('categories.name', DB::raw('SUM(order_items.price * order_items.quantity) as total'))
            ->join('products', 'categories.id', '=', 'products.category_id')
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', $startDate)
            ->whereIn('orders.status', ['paid', 'shipped', 'completed'])
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        $recentOrders = Order::query()
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        $lowStockProducts = Product::query()
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(10)
            ->get();

        $orderStatuses = Order::query()
            ->where('created_at', '>=', $startDate)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return view('admin.reports.index', [
            'period' => $period,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'completedOrders' => $completedOrders,
            'pendingOrders' => $pendingOrders,
            'cancelledOrders' => $cancelledOrders,
            'newCustomers' => $newCustomers,
            'dailySales' => $dailySales,
            'topProducts' => $topProducts,
            'salesByCategory' => $salesByCategory,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
            'orderStatuses' => $orderStatuses,
        ]);
    }
}
