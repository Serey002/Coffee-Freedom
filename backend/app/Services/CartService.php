<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Repositories\CartRepository;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(private readonly CartRepository $cartRepository)
    {
    }

    public function add(User $user, int $productId, int $quantity): CartItem
    {
        $product = Product::query()->findOrFail($productId);
        $existing = $user->cartItems()->where('product_id', $productId)->first();
        $newQuantity = $quantity + ($existing?->quantity ?? 0);

        $this->ensureStock($product, $newQuantity);

        return $user->cartItems()->updateOrCreate(
            ['product_id' => $productId],
            ['quantity' => $newQuantity],
        )->load('product.category');
    }

    public function update(User $user, int $cartItemId, int $quantity): CartItem
    {
        $item = $this->cartRepository->findForUser($user, $cartItemId)->load('product.category');
        $this->ensureStock($item->product, $quantity);
        $item->update(['quantity' => $quantity]);

        return $item;
    }

    private function ensureStock(Product $product, int $quantity): void
    {
        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => ["Only {$product->stock} items are available for {$product->name}."],
            ]);
        }
    }
}
