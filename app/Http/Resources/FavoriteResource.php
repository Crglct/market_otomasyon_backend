<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FavoriteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $image = $this->images?->first();

        return [

            'id' =>
                $this->id,

            'name' =>
                $this->name,

            'slug' =>
                $this->slug,

            'price' =>
                $this->price,

            'discount_rate' =>
                $this->discount_rate,

            'final_price' =>
                $this->final_price,

            'stock' =>
                $this->stock,

            'image' =>

                $image?->image_path

                ? url(
                    'storage/' .
                    $image->image_path
                )

                : null,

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

            'is_favorite' =>
                true
        ];
    }
}