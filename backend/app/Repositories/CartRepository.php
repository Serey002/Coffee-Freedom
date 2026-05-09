<?php

namespace App\Repositories;

use App\Models\CartItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class CartRepository
{
    public function forUser(User $user): Collection
    {
        return $user->cartItems()
            ->with('product.category')
            ->latest()
            ->get();
    }

    public function findForUser(User $user, int $cartItemId): CartItem
    {
        return $user->cartItems()->whereKey($cartItemId)->firstOrFail();
    }
}
