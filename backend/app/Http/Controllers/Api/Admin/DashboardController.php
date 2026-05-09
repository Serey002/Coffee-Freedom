<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\ProductResource;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard)
    {
    }

    public function __invoke(): JsonResponse
    {
        $metrics = $this->dashboard->metrics();

        return response()->json([
            'total_sales' => $metrics['total_sales'],
            'orders_count' => $metrics['orders_count'],
            'customers_count' => $metrics['customers_count'],
            'products_count' => $metrics['products_count'],
            'low_stock' => ProductResource::collection($metrics['low_stock']),
            'recent_orders' => OrderResource::collection($metrics['recent_orders']),
            'sales_by_day' => $metrics['sales_by_day'],
        ]);
    }
}
