<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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

            'size_type' => [

                'nullable',

                'in:ML,L,GR,KG,ADET'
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

            'usage_recommendation' => [

                'nullable',

                'string'
            ],

            'business_number' => [

                'nullable',

                'string',

                'max:255'
            ],

            'manufacturer_name' => [

                'nullable',

                'string',

                'max:255'
            ],

            'manufacturer_code' => [

                'nullable',

                'string',

                'max:255'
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

                'required',

                'array',

                'min:1'
            ],

            'images.*' => [

                'required',

                'image',

                'mimes:jpg,jpeg,png,webp',

                'max:2048'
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

            'name.max' =>

                'Ürün adı en fazla 255 karakter olabilir',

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

            'size_type.in' =>

                'Geçersiz ölçü tipi',

            'discount_rate.numeric' =>

                'İndirim oranı sayı olmalı',

            'discount_rate.min' =>

                'İndirim oranı negatif olamaz',

            'discount_rate.max' =>

                'İndirim oranı 100’den büyük olamaz',

            'images.required' =>

                'En az 1 fotoğraf gerekli',

            'images.array' =>

                'Fotoğraflar liste olmalı',

            'images.min' =>

                'En az 1 fotoğraf yüklemelisin',

            'images.*.image' =>

                'Dosya resim olmalı',

            'images.*.mimes' =>

                'Sadece jpg, jpeg, png, webp yükleyebilirsin',

            'images.*.max' =>

                'Fotoğraf en fazla 2MB olabilir',
        ];
    }
}