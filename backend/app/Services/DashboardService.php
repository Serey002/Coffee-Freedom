<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function metrics(): array
    {
        $completedStatuses = ['paid', 'preparing', 'shipped', 'completed'];

        return [
            'total_sales' => (float) Order::query()->whereIn('status', $completedStatuses)->sum('total_price'),
            'orders_count' => Order::query()->count(),
            'customers_count' => User::query()->where('role', 'customer')->count(),
            'products_count' => Product::query()->count(),
            'low_stock' => Product::query()->with('category')->where('stock', '<=', 5)->orderBy('stock')->limit(8)->get(),
            'recent_orders' => Order::query()->with('user')->latest()->limit(8)->get(),
            'sales_by_day' => Order::query()
                ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
                ->whereIn('status', $completedStatuses)
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('date')
                ->limit(14)
                ->get(),
        ];
    }
}
