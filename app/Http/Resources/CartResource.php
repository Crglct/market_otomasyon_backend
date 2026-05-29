<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $image = $this->product?->images?->first();

        $stock = $this->product?->stock ?? 0;

        $price = (float) (
            $this->product?->price ?? 0
        );

        return [

            'id' => $this->id,

            'product_id' =>
                $this->product?->id,

            'product_name' =>
                $this->product?->name,

            'slug' =>
                $this->product?->slug,

            'price' =>
                $price,

            'quantity' =>
                $this->quantity,

            'subtotal' =>
                $price *
                $this->quantity,

            'stock' => $stock,

            'stock_status' =>

                $stock <= 0

                ? 'out_of_stock'

                : (
                    $stock <= 3

                    ? 'low_stock'

                    : 'in_stock'
                ),

            'stock_text' =>

                $stock <= 0

                ? 'Tükendi'

                : (
                    $stock <= 3

                    ? 'Son ' .
                    $stock .
                    ' ürün'

                    : 'Stokta mevcut'
                ),

            'max_quantity' => $stock,

            'is_available' =>
                $stock > 0,

            'image' => $image
                ? url(
                    'storage/' .
                    $image->image_path
                )
                : null,
        ];
    }
}