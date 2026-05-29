<?php

namespace App\Services;

use App\Models\ProductImage;

class ProductImageService
{
    public function store(array $data)
    {
        $path = $data['image']->store(
            'products',
            'public'
        );

        return ProductImage::create([

            'product_id' =>

                $data['product_id'],

            'image_path' =>

                $path,

            'is_main' =>

                $data['is_main']
                ?? false,

            'order' =>

                $data['order']
                ?? 0,
        ]);
    }
}