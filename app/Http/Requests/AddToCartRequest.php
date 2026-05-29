<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'product_id' => [
                'required',
                'exists:products,id'
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1'
            ],
        ];
    }

    public function messages(): array
    {
        return [

            'product_id.required' =>
                'Ürün zorunlu',

            'product_id.exists' =>
                'Geçersiz ürün',

            'quantity.required' =>
                'Adet zorunlu',

            'quantity.integer' =>
                'Adet sayı olmalı',

            'quantity.min' =>
                'En az 1 adet eklemelisin',
        ];
    }
}