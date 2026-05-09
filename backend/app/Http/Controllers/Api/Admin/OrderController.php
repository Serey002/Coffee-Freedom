<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return OrderResource::collection(Order::query()->with('user', 'items.product')->latest()->paginate(20));
    }

    public function show(Order $order): OrderResource
    {
        return new OrderResource($order->load('user', 'items.product.category'));
    }

    public function update(OrderStatusRequest $request, Order $order): OrderResource
    {
        $order->update($request->validated());

        return new OrderResource($order->refresh()->load('user', 'items.product.category'));
    }
}
