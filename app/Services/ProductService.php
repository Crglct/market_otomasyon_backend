<?php

namespace App\Services;

use App\Enums\ErrorCode;
use App\Exceptions\BaseException;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {

            $product = Product::create([

                'name' =>
                    $data['name'],

                'description' =>
                    $data['description'] ?? null,

                'category_id' =>
                    $data['category_id'],

                'brand_id' =>
                    $data['brand_id'],

                'active' =>
                    $data['active'] ?? true,

                'price' =>
                    $data['price'],

                'stock' =>
                    $data['stock'],

                'barcode' =>
                    $data['barcode'],

                'expire_date' =>
                    $data['expire_date'] ?? null,

                'size' =>
                    $data['size'] ?? null,

                'size_type' =>
                    $data['size_type'] ?? null,

                'country' =>
                    $data['country'] ?? null,

                'storage' =>
                    $data['storage'] ?? null,

                'contents' =>
                    $data['contents'] ?? null,

                'usage_recommendation' =>
                    $data['usage_recommendation'] ?? null,

                'business_number' =>
                    $data['business_number'] ?? null,

                'manufacturer_name' =>
                    $data['manufacturer_name'] ?? null,

                'manufacturer_code' =>
                    $data['manufacturer_code'] ?? null,

                'discount_rate' =>
                    $data['discount_rate'] ?? 0,

                'slug' =>

                    Str::slug(
                        $data['name']
                    ) . '-' . uniqid(),
            ]);

            if (isset($data['images'])) {

                foreach (
                    $data['images']
                    as $index => $image
                ) {

                    $path = $image->store(
                        'products',
                        'public'
                    );

                    ProductImage::create([

                        'product_id' =>
                            $product->id,

                        'image_path' =>
                            $path,

                        'is_main' =>
                            $index === 0,

                        'order' =>
                            $index,
                    ]);
                }
            }

            return $product->load(

                'images',

                'category',

                'brand'
            );
        });
    }

    public function index()
    {
        return Product::with([

            'favorites',

            'images',

            'category',

            'brand'
        ])

            ->withAvg('reviews', 'rating')

            ->withCount('reviews')

            ->paginate(12);
    }
    public function show($slug)
    {
        return Product::with([

            'favorites',

            'images',

            'category',

            'brand',

            'reviews.user'
        ])

            ->withAvg('reviews', 'rating')

            ->withCount('reviews')

            ->where('slug', $slug)

            ->firstOrFail();
    }

    public function update($id, array $data)
    {
        $product = Product::find($id);

        if (!$product) {
            throw new BaseException(
                ErrorCode::NOT_FOUND
            );
        }

        $product->fill($data);

        if (!$product->isDirty()) {
            throw new BaseException(
                ErrorCode::NO_CHANGES_DETECTED
            );
        }

        $product->save();

        return $product;
    }

    public function delete($id)
    {
        $product = Product::find($id);

        if (!$product) {
            throw new BaseException(
                ErrorCode::NOT_FOUND
            );
        }

        $product->delete();

        return true;
    }

    public function restore($id)
    {
        $product = Product::withTrashed()
            ->find($id);

        if (!$product) {
            throw new BaseException(
                ErrorCode::NOT_FOUND
            );
        }

        if (!$product->trashed()) {
            throw new BaseException(
                ErrorCode::ALREADY_ACTIVE
            );
        }

        $product->restore();

        return $product;
    }

    public function filter(array $filters)
    {
        $query = $this->baseQuery();

        $this->applySearch($query, $filters);

        $this->applyCategory($query, $filters);

        $this->applyBrand($query, $filters);

        $this->applyPrice($query, $filters);

        $this->applySorting($query, $filters);

        return $query->paginate(12);

    }
    private function baseQuery()
    {
        return Product::query()

            ->with([

                'favorites',

                'images',

                'category',

                'brand'
            ])

            ->withAvg(
                'reviews',
                'rating'
            )

            ->withCount(
                'reviews'
            );
    }
    private function applySearch(
        $query,
        $filters
    ) {

        if (
            !empty($filters['search'])
        ) {

            $search =
                $filters['search'];

            $query->where(

                function ($q) use ($search) {

                    $q->where(
                        'name',
                        'ILIKE',
                        "%{$search}%"
                    )

                        ->orWhereHas(

                            'brand',

                            function ($brandQuery) use ($search) {

                                $brandQuery->where(
                                    'name',
                                    'ILIKE',
                                    "%{$search}%"
                                );
                            }
                        )

                        ->orWhereHas(

                            'category',

                            function ($categoryQuery) use ($search) {

                                $categoryQuery->where(
                                    'name',
                                    'ILIKE',
                                    "%{$search}%"
                                );
                            }
                        );
                }
            );
        }
    }

    private function applyCategory($query, $filters)
    {
        if (!empty($filters['category_id'])) {

            $categories = explode(
                ',',
                $filters['category_id']
            );

            $query->whereIn(
                'category_id',
                $categories
            );
        }
    }

    private function applyBrand($query, $filters)
    {
        if (!empty($filters['brand_id'])) {

            $query->where(
                'brand_id',
                $filters['brand_id']
            );
        }
    }


    private function applyPrice(
        $query,
        $filters
    ) {

        if (!empty($filters['min_price'])) {

            $query->where(
                'price',
                '>=',
                $filters['min_price']
            );
        }

        if (!empty($filters['max_price'])) {

            $query->where(
                'price',
                '<=',
                $filters['max_price']
            );
        }
    }

    private function applySorting(
        $query,
        $filters
    ) {

        if (
            empty($filters['sort'])
        ) {
            return;
        }

        switch ($filters['sort']) {

            case 'price_asc':

                $query->orderBy(
                    'price',
                    'asc'
                );

                break;



            case 'price_desc':

                $query->orderBy(
                    'price',
                    'desc'
                );

                break;



            case 'newest':

                $query->latest();

                break;



            case 'most_reviewed':

                $query->orderByDesc(
                    'reviews_count'
                );

                break;



            case 'top_rated':

                $query->orderByDesc(
                    'reviews_avg_rating'
                );

                break;
        }
    }

    public function adminIndex()
    {
        return Product::withTrashed()

            ->with([

                'category',

                'brand',

                'images'
            ])

            ->latest()

            ->paginate(10);
    }

    public function adminShow($id)
    {
        return Product::withTrashed()

            ->with([

                'category',

                'brand',

                'images'
            ])

            ->findOrFail($id);
    }
    public function adminFilter(array $filters)
    {
        $query = Product::withTrashed()

            ->with([

                'category',

                'brand',

                'images'
            ]);
        if (!empty($filters['search'])) {

            $search = $filters['search'];

            $query->where(

                function ($q) use ($search) {

                    $q->where(
                        'name',
                        'ILIKE',
                        "%{$search}%"
                    )

                        ->orWhere(
                            'barcode',
                            'ILIKE',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'country',
                            'ILIKE',
                            "%{$search}%"
                        )

                        ->orWhereHas(

                            'brand',

                            function ($brandQuery) use ($search) {

                                $brandQuery->where(
                                    'name',
                                    'ILIKE',
                                    "%{$search}%"
                                );
                            }
                        )

                        ->orWhereHas(

                            'category',

                            function ($categoryQuery) use ($search) {

                                $categoryQuery->where(
                                    'name',
                                    'ILIKE',
                                    "%{$search}%"
                                );
                            }
                        );
                }
            );
        }

        if (!empty($filters['category_id'])) {

            $query->where(
                'category_id',
                $filters['category_id']
            );
        }



        if (!empty($filters['status'])) {


            if ($filters['status'] === 'active') {

                $query->whereNull(
                    'deleted_at'
                );
            }


            if ($filters['status'] === 'passive') {

                $query->onlyTrashed();
            }
        }



        return $query
            ->latest()
            ->paginate(10);
    }

    public function adminUpdate(
        $id,
        array $data
    ) {

        $product = Product::with([

            'images',
            'category',
            'brand'
        ])

            ->find($id);



        if (!$product) {

            throw new BaseException(
                ErrorCode::NOT_FOUND
            );
        }



        try {

            $this->updateProduct(
                $product,
                $data
            );

            return $product->fresh([

                'images',
                'category',
                'brand'
            ]);

        } catch (\Throwable $e) {

            dd($e->getMessage());
        }
    }

    private function updateProduct(
        Product $product,
        array $data
    ): void {

        $product->update([

            'name' =>

                $data['name'],

            'slug' =>

                Str::slug(
                    $data['name']
                ) . '-' . $product->id,

            'description' =>

                $data['description']
                ?? null,

            'category_id' =>

                $data['category_id'],

            'brand_id' =>

                $data['brand_id'],

            'active' =>

                $data['active'] ?? true,

            'price' =>

                $data['price'],

            'stock' =>

                $data['stock'],

            'barcode' =>

                $data['barcode'],

            'expire_date' =>

                $data['expire_date']
                ?? null,

            'size' =>

                $data['size']
                ?? null,

            'size_type' =>

                $data['size_type']
                ?? null,

            'country' =>

                $data['country']
                ?? null,

            'storage' =>

                $data['storage']
                ?? null,

            'contents' =>

                $data['contents']
                ?? null,

            'usage_recommendation' =>

                $data['usage_recommendation']
                ?? null,

            'business_number' =>

                $data['business_number']
                ?? null,

            'manufacturer_name' =>

                $data['manufacturer_name']
                ?? null,

            'manufacturer_code' =>

                $data['manufacturer_code']
                ?? null,

            'discount_rate' =>

                $data['discount_rate']
                ?? 0,
        ]);


        if (
            !empty(
            $data['deleted_images']
        )
        ) {

            ProductImage::whereIn(

                'id',

                $data['deleted_images']

            )->delete();
        }

        if (!empty($data['images'])) {

            $lastOrder =
                ProductImage::where(
                    'product_id',
                    $product->id
                )->max('order') ?? 0;

            foreach (
                $data['images']
                as $index => $image
            ) {

                $path = $image->store(
                    'products',
                    'public'
                );

                ProductImage::create([

                    'product_id' =>
                        $product->id,

                    'image_path' =>
                        $path,

                    'is_main' =>
                        false,

                    'order' =>
                        $lastOrder + $index + 1,
                ]);
            }
        }
    }





}