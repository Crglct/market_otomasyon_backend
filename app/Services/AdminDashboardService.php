<?php

namespace App\Services;


use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    public function index()
    {
        $latestOrders = DB::table('order_summary_view')
            ->latest('created_at')
            ->take(5)
            ->get();


        $monthlyRevenue = Order::query()

            ->where('payment_status', 'paid')

            ->whereNotIn('status', [
                'cancelled'
            ])

            ->whereMonth(
                'created_at',
                now()->month
            )

            ->whereYear(
                'created_at',
                now()->year
            )

            ->sum('total_price');



        return [

            'total_products' =>
                Product::count(),

            'total_orders' =>
                Order::count(),

            'total_users' =>
                User::count(),

            'total_revenue' =>
                $monthlyRevenue,

            'latest_orders' =>
                $latestOrders
        ];
    }
}