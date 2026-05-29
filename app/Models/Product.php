<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\ProductImage;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Review;
use App\Models\Favorite;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [

        'name',

        'description',

        'slug',

        'category_id',

        'brand_id',

        'active',

        'view_count',

        'price',

        'stock',

        'discount_rate',

        'barcode',

        'expire_date',

        'size',

        'size_type',

        'country',

        'contents',

        'storage',

        'usage_recommendation',

        'business_number',

        'manufacturer_name',

        'manufacturer_code',
    ];

    protected $casts = [

        'price' => 'decimal:2',

        'discount_rate' => 'decimal:2',

        'active' => 'boolean',

        'expire_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(
            Category::class
        );
    }

    public function brand()
    {
        return $this->belongsTo(
            Brand::class
        );
    }

    public function reviews()
    {
        return $this->hasMany(
            Review::class
        );
    }

    public function favorites()
    {
        return $this->hasMany(
            Favorite::class
        );
    }

    public function images()
    {
        return $this->hasMany(
            ProductImage::class
        );
    }

    public function cartItems()
    {
        return $this->hasMany(
            CartItem::class
        );
    }

    public function orderItems()
    {
        return $this->hasMany(
            OrderItem::class
        );
    }

    public function getFinalPriceAttribute()
    {
        return round(

            $this->price -

            (
                $this->price *
                $this->discount_rate / 100
            ),

            2
        );
    }
}