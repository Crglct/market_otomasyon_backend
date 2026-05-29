<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [

            'id' => $this->id,

            'name' => $this->name,

            'slug' => $this->slug,

            'description' => $this->description,

            'price' => (float) $this->price,

            'stock' => $this->stock,

            'barcode' => $this->barcode,

            'expire_date' => $this->expire_date,

            'size' => $this->size,

            'country' => $this->country,

            'storage' => $this->storage,

            'contents' => $this->contents,

            'discount_rate' =>

                (float) $this->discount_rate,

            'final_price' =>

                (float) $this->final_price,

            'is_active' =>

                $this->active,

            'category' => [

                'id' =>

                    $this->category?->id,

                'name' =>

                    $this->category?->name,
            ],

            'brand' => [

                'id' =>

                    $this->brand?->id,

                'name' =>

                    $this->brand?->name,
            ],

            'reviews_avg_rating' => round(

                $this->reviews_avg_rating ?? 0,

                1
            ),

            'reviews_count' =>

                $this->reviews_count ?? 0,

            'images' =>

                ProductImageResource::collection(

                    $this->images
                        ->sortBy('order')
                        ->values()
                ),

            'created_at' =>

                $this->created_at
                        ?->format('d.m.Y H:i'),
        ];
    }
}