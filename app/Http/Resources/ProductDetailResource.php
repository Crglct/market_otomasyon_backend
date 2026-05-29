<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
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

            'expire_date' => $this->expire_date
                ? \Carbon\Carbon::parse(
                    $this->expire_date
                )->format('Y-m-d')
                : null,

            'size' => $this->size,

            'size_type' => $this->size_type,

            'country' => $this->country,

            'storage' => $this->storage,

            'contents' => $this->contents,

            'usage_recommendation' =>
                $this->usage_recommendation,

            'business_number' =>
                $this->business_number,

            'manufacturer_name' =>
                $this->manufacturer_name,

            'manufacturer_code' =>
                $this->manufacturer_code,

            'discount_rate' =>
                (float) $this->discount_rate,

            'final_price' =>
                (float) $this->final_price,

            'is_active' =>
                $this->active,

            'brand_id' =>
                $this->brand?->id,

            'category_id' =>
                $this->category?->id,

            'brand' => [

                'id' =>
                    $this->brand?->id,

                'name' =>
                    $this->brand?->name,
            ],

            'category' => [

                'id' =>
                    $this->category?->id,

                'name' =>
                    $this->category?->name,
            ],

            'reviews_avg_rating' => round(

                $this->reviews_avg_rating ?? 0,

                1
            ),

            'reviews_count' =>
                $this->reviews_count ?? 0,

            'is_favorite' => auth()->check()

                ? $this->favorites
                    ->contains(
                        'user_id',
                        auth()->id()
                    )

                : false,

            'images' => $this->images
                ->sortBy('order')
                ->values()
                ->map(function ($image) {

                    return [

                        'id' => $image->id,

                        'url' => $image->image_path

                            ? url(
                                'storage/' .
                                $image->image_path
                            )

                            : null,

                        'is_main' =>
                            $image->is_main,

                        'order' =>
                            $image->order,
                    ];
                }),

            'created_at' =>

                $this->created_at
                    ?->format('d.m.Y H:i'),
        ];
    }
}