<?php

namespace App\Services;

use App\Models\Product;

class HomeService
{
    public function bestSellers()
    {
        return Product::with([

            'favorites',

            'brand',

            'images',

            'category'

        ])

            ->withAvg(
                'reviews',
                'rating'
            )

            ->withCount(
                'reviews'
            )

            ->orderByDesc(
                'view_count'
            )

            ->take(8)

            ->get();
    }

    public function newArrivals()
    {
        return Product::with([

            'favorites',

            'brand',

            'images',

            'category'

        ])

            ->withAvg(
                'reviews',
                'rating'
            )

            ->withCount(
                'reviews'
            )

            ->latest()

            ->take(8)

            ->get();
    }

    public function discountedProducts()
    {
        return Product::with([

            'favorites',

            'brand',

            'images',

            'category'

        ])

            ->withAvg(
                'reviews',
                'rating'
            )

            ->withCount(
                'reviews'
            )

            ->where(
                'discount_rate',
                '>',
                0
            )

            ->latest()

            ->take(8)

            ->get();
    }
}