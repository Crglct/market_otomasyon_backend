<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminProductListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $firstImage =
            $this->images?->first();

        return [

            'id' => $this->id,

            'name' => $this->name,

            'slug' => $this->slug,

            'image' => $firstImage
                ? asset(
                    'storage/' .
                    $firstImage->image_path
                )
                : null,

            'category' =>
                $this->category?->name,

            'brand' =>
                $this->brand?->name,

            'price' =>
                $this->price,

            'discount_rate' =>
                $this->discount_rate,

            'final_price' =>
                $this->final_price,

            'stock' =>
                $this->stock,

            'status' =>
                !$this->deleted_at,

            'created_at' =>
                $this->created_at
                    ->format('d.m.Y'),
        ];
    }
}