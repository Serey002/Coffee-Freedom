<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\CartItemRequest;
use App\Http\Requests\Cart\CartQuantityRequest;
use App\Http\Resources\CartItemResource;
use App\Repositories\CartRepository;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CartController extends Controller
{
    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly CartService $cartService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return CartItemResource::collection($this->cartRepository->forUser($request->user()));
    }

    public function store(CartItemRequest $request): CartItemResource
    {
        $item = $this->cartService->add(
            $request->user(),
            (int) $request->integer('product_id'),
            (int) $request->integer('quantity'),
        );

        return new CartItemResource($item);
    }

    public function update(CartQuantityRequest $request, int $cartItem): CartItemResource
    {
        $item = $this->cartService->update(
            $request->user(),
            $cartItem,
            (int) $request->integer('quantity'),
        );

        return new CartItemResource($item);
    }

    public function destroy(Request $request, int $cartItem): JsonResponse
    {
        $this->cartRepository->findForUser($request->user(), $cartItem)->delete();

        return response()->json(['message' => 'Cart item removed.']);
    }
}
