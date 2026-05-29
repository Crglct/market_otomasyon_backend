<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductImageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'url' => $this->image_path

                ? url(
                    'storage/' .
                    $this->image_path
                )

                : null,

            'is_main' =>

                $this->is_main,

            'order' =>

                $this->order,
        ];
    }
}