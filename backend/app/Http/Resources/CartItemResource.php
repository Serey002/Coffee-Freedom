<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $product = $this->whenLoaded('product');
        $lineTotal = $this->product ? (float) $this->product->price * $this->quantity : 0;

        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product' => new ProductResource($product),
            'quantity' => $this->quantity,
            'line_total' => round($lineTotal, 2),
        ];
    }
}
