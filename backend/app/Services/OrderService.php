<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function checkout(User $user, array $data): Order
    {
        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            throw ValidationException::withMessages(['cart' => ['Your cart is empty.']]);
        }

        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                throw ValidationException::withMessages([
                    'cart' => ["{$item->product->name} only has {$item->product->stock} in stock."],
                ]);
            }
        }

        return DB::transaction(function () use ($user, $data, $cartItems): Order {
            $total = $cartItems->sum(fn ($item) => (float) $item->product->price * $item->quantity);

            $order = $user->orders()->create([
                ...$data,
                'total_price' => $total,
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $user->cartItems()->delete();

            return $order->load('items.product.category');
        });
    }
}
