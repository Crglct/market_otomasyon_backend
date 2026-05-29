<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'name' => [

                'sometimes',

                'string',

                'min:2',

                'max:255'
            ],

            'description' => [

                'sometimes',

                'nullable',

                'string'
            ],

            'category_id' => [

                'sometimes',

                'exists:categories,id'
            ],

            'brand_id' => [

                'sometimes',

                'exists:brands,id'
            ],

            'price' => [

                'sometimes',

                'numeric',

                'min:0'
            ],

            'stock' => [

                'sometimes',

                'integer',

                'min:0'
            ],

            'barcode' => [

                'sometimes',

                'string',

                'max:255'
            ],

            'expire_date' => [

                'sometimes',

                'nullable',

                'date'
            ],

            'size' => [

                'sometimes',

                'nullable',

                'string',

                'max:100'
            ],

            'size_type' => [

                'sometimes',

                'nullable',

                'in:ML,L,GR,KG,ADET'
            ],

            'country' => [

                'sometimes',

                'nullable',

                'string',

                'max:100'
            ],

            'storage' => [

                'sometimes',

                'nullable',

                'string'
            ],

            'contents' => [

                'sometimes',

                'nullable',

                'string'
            ],

            'usage_recommendation' => [

                'sometimes',

                'nullable',

                'string'
            ],

            'business_number' => [

                'sometimes',

                'nullable',

                'string',

                'max:255'
            ],

            'manufacturer_name' => [

                'sometimes',

                'nullable',

                'string',

                'max:255'
            ],

            'manufacturer_code' => [

                'sometimes',

                'nullable',

                'string',

                'max:255'
            ],

            'discount_rate' => [

                'sometimes',

                'nullable',

                'numeric',

                'min:0',

                'max:100'
            ],

            'active' => [

                'sometimes',

                'boolean'
            ],

            'images' => [

                'sometimes',

                'array'
            ],

            'images.*' => [

                'sometimes',

                'image',

                'mimes:jpg,jpeg,png,webp',

                'max:2048'
            ],
        ];
    }

    public function messages(): array
    {
        return [

            'name.min' =>

                'Ürün adı en az 2 karakter olmalı',

            'name.max' =>

                'Ürün adı en fazla 255 karakter olabilir',

            'category_id.exists' =>

                'Geçersiz kategori seçildi',

            'brand_id.exists' =>

                'Geçersiz marka seçildi',

            'price.numeric' =>

                'Fiyat sayı olmalı',

            'price.min' =>

                'Fiyat negatif olamaz',

            'stock.integer' =>

                'Stok sayı olmalı',

            'stock.min' =>

                'Stok negatif olamaz',

            'expire_date.date' =>

                'Geçerli tarih gir',

            'size_type.in' =>

                'Geçersiz ölçü tipi',

            'discount_rate.numeric' =>

                'İndirim sayı olmalı',

            'discount_rate.min' =>

                'İndirim negatif olamaz',

            'discount_rate.max' =>

                'İndirim 100’den büyük olamaz',

            'active.boolean' =>

                'Aktif alanı true/false olmalı',

            'images.array' =>

                'Fotoğraflar liste olmalı',

            'images.*.image' =>

                'Dosya resim olmalı',

            'images.*.mimes' =>

                'Sadece jpg, jpeg, png, webp yükleyebilirsin',

            'images.*.max' =>

                'Fotoğraf en fazla 2MB olabilir',
        ];
    }
}