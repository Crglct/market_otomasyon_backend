<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Exceptions\BaseException;
use App\Enums\ErrorCode;

class CartService
{

    public function add(array $data)
    {
        $userId = auth()->id();

        if (!$userId) {

            throw new BaseException(
                ErrorCode::UNAUTHORIZED
            );
        }

        $product = Product::where(
            'active',
            true
        )->find(
                $data['product_id']
            );
            
        if (!$product) {

            throw new BaseException(
                ErrorCode::NOT_FOUND
            );
        }

        if (
            $product->stock <
            $data['quantity']
        ) {

            throw new BaseException(
                ErrorCode::INSUFFICIENT_STOCK
            );
        }


        $cartItem = CartItem::where(

            'user_id',
            $userId

        )

            ->where(
                'product_id',
                $data['product_id']
            )

            ->first();


        if ($cartItem) {

            $newQuantity =

                $cartItem->quantity +

                $data['quantity'];



            if (
                $product->stock <
                $newQuantity
            ) {

                throw new BaseException(
                    ErrorCode::INSUFFICIENT_STOCK
                );
            }

            $cartItem->quantity =
                $newQuantity;

            $cartItem->save();

            return $cartItem->fresh([
                'product.images'
            ]);
        }


        return CartItem::create([

            'user_id' =>
                $userId,

            'product_id' =>
                $data['product_id'],

            'quantity' =>
                $data['quantity'],
        ])->load([

                    'product.images'
                ]);
    }

    public function get()
    {
        $userId = auth()->id();

        return CartItem::with([

            'product.images',

            'product.category',

            'product.brand'
        ])

            ->where(
                'user_id',
                $userId
            )

            ->latest()

            ->get();
    }

    public function update(
        $id,
        array $data
    ) {

        $cartItem = CartItem::where(

            'id',
            $id

        )

            ->where(
                'user_id',
                auth()->id()
            )

            ->first();

        if (!$cartItem) {

            throw new BaseException(
                ErrorCode::NOT_FOUND
            );
        }

        $product = Product::find(
            $cartItem->product_id
        );

        if (
            $product->stock <
            $data['quantity']
        ) {

            throw new BaseException(
                ErrorCode::INSUFFICIENT_STOCK
            );
        }

        $cartItem->quantity =
            $data['quantity'];

        $cartItem->save();

        return $cartItem->fresh([

            'product.images'
        ]);
    }

    public function remove($id)
    {
        $cartItem = CartItem::where(

            'id',
            $id

        )

            ->where(
                'user_id',
                auth()->id()
            )

            ->first();

        if (!$cartItem) {

            throw new BaseException(
                ErrorCode::NOT_FOUND
            );
        }

        $cartItem->delete();

        return true;
    }

    public function clear()
    {
        CartItem::where(

            'user_id',
            auth()->id()

        )->delete();

        return true;
    }
}