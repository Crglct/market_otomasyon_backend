<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFullProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }



    public function rules(): array
    {
        return [

            'name' => [

                'required',

                'string',

                'min:2',

                'max:255'
            ],

            'description' => [

                'nullable',

                'string'
            ],

            'category_id' => [

                'required',

                'exists:categories,id'
            ],

            'brand_id' => [

                'required',

                'exists:brands,id'
            ],

            'price' => [

                'required',

                'numeric',

                'min:0'
            ],

            'stock' => [

                'required',

                'integer',

                'min:0'
            ],

            'barcode' => [

                'required',

                'string',

                'max:255'
            ],

            'expire_date' => [

                'nullable',

                'date'
            ],

            'size' => [

                'nullable',

                'string',

                'max:100'
            ],

            'country' => [

                'nullable',

                'string',

                'max:100'
            ],

            'storage' => [

                'nullable',

                'string'
            ],

            'contents' => [

                'nullable',

                'string'
            ],

            'discount_rate' => [

                'nullable',

                'numeric',

                'min:0',

                'max:100'
            ],

            'active' => [

                'nullable',

                'boolean'
            ],

            'images' => [

                'nullable',

                'array'
            ],

            'images.*' => [

                'array'
            ],

            'images.*.id' => [

                'nullable',

                'exists:product_images,id'
            ],

            'images.*.file' => [

                'nullable',

                'image',

                'mimes:jpg,jpeg,png,webp',

                'max:2048'
            ],

            'images.*.is_main' => [

                'nullable',

                'boolean'
            ],

            'images.*.order' => [

                'nullable',

                'integer'
            ],

            'deleted_images' => [

                'nullable',

                'array'
            ],

            'deleted_images.*' => [

                'integer'
            ],
        ];
    }



    public function messages(): array
    {
        return [

            'name.required' =>

                'Ürün adı zorunlu',

            'name.min' =>

                'Ürün adı en az 2 karakter olmalı',

            'category_id.required' =>

                'Kategori seçmelisin',

            'category_id.exists' =>

                'Geçersiz kategori',

            'brand_id.required' =>

                'Marka seçmelisin',

            'brand_id.exists' =>

                'Geçersiz marka',

            'price.required' =>

                'Fiyat zorunlu',

            'price.numeric' =>

                'Fiyat sayı olmalı',

            'price.min' =>

                'Fiyat negatif olamaz',

            'stock.required' =>

                'Stok zorunlu',

            'stock.integer' =>

                'Stok sayı olmalı',

            'stock.min' =>

                'Stok negatif olamaz',

            'barcode.required' =>

                'Barkod zorunlu',

            'expire_date.date' =>

                'Geçerli tarih gir',

            'discount_rate.numeric' =>

                'İndirim oranı sayı olmalı',

            'discount_rate.min' =>

                'İndirim oranı negatif olamaz',

            'discount_rate.max' =>

                'İndirim oranı 100’den büyük olamaz',

            'images.*.file.image' =>

                'Dosya resim olmalı',

            'images.*.file.mimes' =>

                'Sadece jpg, jpeg, png, webp yüklenebilir',

            'images.*.file.max' =>

                'Resim max 2MB olabilir',
        ];
    }
}