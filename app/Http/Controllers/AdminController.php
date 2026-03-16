<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $isSeller = $user->isSeller() && !$user->isAdmin();

        if ($isSeller) {
            $totalProducts = Product::query()->where('user_id', $user->id)->count();
            $lowStockProducts = Product::query()
                ->where('user_id', $user->id)
                ->where('stock', '<=', 5)
                ->orderBy('stock')
                ->take(5)
                ->get();

            $sellerProductIds = Product::query()->where('user_id', $user->id)->pluck('id');
            $orderIds = OrderItem::query()->whereIn('product_id', $sellerProductIds)->pluck('order_id')->unique();
            
            $totalOrders = Order::query()->whereIn('id', $orderIds)->count();
            $totalSales = OrderItem::query()
                ->whereIn('product_id', $sellerProductIds)
                ->whereHas('order', fn($q) => $q->whereIn('status', ['paid', 'shipped', 'completed']))
                ->sum(\DB::raw('price * quantity'));

            $recentOrders = Order::query()
                ->whereIn('id', $orderIds)
                ->with('user')
                ->latest()
                ->take(5)
                ->get();

            return view('admin.dashboard', [
                'totalUsers' => null,
                'totalProducts' => $totalProducts,
                'totalOrders' => $totalOrders,
                'totalSales' => $totalSales,
                'recentOrders' => $recentOrders,
                'lowStockProducts' => $lowStockProducts,
                'isSeller' => true,
            ]);
        }

        $totalUsers = User::query()->count();
        $totalProducts = Product::query()->count();
        $totalOrders = Order::query()->count();
        $totalSales = Order::query()->whereIn('status', ['paid', 'shipped', 'completed'])->sum('total_price');

        $recentOrders = Order::query()->with('user')->latest()->take(5)->get();
        $lowStockProducts = Product::query()->where('stock', '<=', 5)->orderBy('stock')->take(5)->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
            'totalSales' => $totalSales,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
            'isSeller' => false,
        ]);
    }
}
