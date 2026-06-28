<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats()
    {
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();

        // Monthly revenue (last 6 months)
        $monthlyRevenue = Order::where('status', '!=', 'cancelled')
            ->where('order_date', '>=', Carbon::now()->subMonths(6))
            ->select(
                DB::raw("DATE_FORMAT(order_date, '%Y-%m') as month"),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Orders by day (last 7 days)
        $ordersByDay = Order::where('order_date', '>=', Carbon::now()->subDays(7))
            ->select(
                DB::raw("DATE_FORMAT(order_date, '%Y-%m-%d') as day"),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // Recent orders
        $recentOrders = Order::with('items.product')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_id' => 'CMD-' . str_pad((string) $order->id, 3, '0', STR_PAD_LEFT),
                    'client_name' => $order->client_name,
                    'total' => (float) $order->total_amount,
                    'status' => $order->status,
                    'date' => $order->created_at->format('Y-m-d'),
                ];
            });

        return response()->json([
            'total_orders' => $totalOrders,
            'total_products' => $totalProducts,
            'total_revenue' => (float) $totalRevenue,
            'pending_orders' => $pendingOrders,
            'monthly_revenue' => $monthlyRevenue,
            'orders_by_day' => $ordersByDay,
            'recent_orders' => $recentOrders,
        ]);
    }
}
