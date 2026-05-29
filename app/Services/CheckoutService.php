<?php

namespace App\Services;

use App\Models\CartItem;

use App\Exceptions\BaseException;
use App\Enums\ErrorCode;

class CheckoutService
{
    public function validateCart(): array
    {
        $userId = auth()->id();

        if (!$userId) {

            throw new BaseException(
                ErrorCode::UNAUTHORIZED
            );
        }

        $cartItems = $this->getCartItems(
            $userId
        );

        $this->ensureCartNotEmpty(
            $cartItems
        );

        $subtotal = $this->calculateSubtotal(
            $cartItems
        );

        $shipping = $subtotal >= 3000
            ? 0
            : 99;

        return [

            'items' => $cartItems,

            'subtotal' =>
                round($subtotal, 2),

            'shipping' =>
                $shipping,

            'total' =>
                round(
                    $subtotal + $shipping,
                    2
                ),
        ];
    }

    protected function getCartItems(
        int $userId
    ) {
        return CartItem::with([

            'product',
            'product.images'

        ])
            ->where(
                'user_id',
                $userId
            )
            ->get();
    }

    protected function ensureCartNotEmpty(
        $cartItems
    ): void {

        if ($cartItems->isEmpty()) {

            throw new BaseException(
                ErrorCode::EMPTY_CART
            );
        }
    }

    protected function calculateSubtotal(
        $cartItems
    ): float {

        $subtotal = 0;

        foreach ($cartItems as $item) {

            $this->validateCartItem(
                $item
            );

            $price =
                $item->product?->price ?? 0;

            $subtotal +=
                $price *
                $item->quantity;
        }

        return $subtotal;
    }

    protected function validateCartItem(
        $item
    ): void {

        $this->ensureProductExists(
            $item
        );

        $this->ensureProductActive(
            $item
        );

        $this->ensureStockAvailable(
            $item
        );
    }

    protected function ensureProductExists(
        $item
    ): void {

        if (
            !$item->product
        ) {

            throw new BaseException(
                ErrorCode::PRODUCT_NOT_FOUND
            );
        }
    }

    protected function ensureProductActive(
        $item
    ): void {

        if (
            !$item->product->active
        ) {

            throw new BaseException(
                ErrorCode::PRODUCT_NOT_ACTIVE
            );
        }
    }

    protected function ensureStockAvailable(
        $item
    ): void {

        if (

            $item->product->stock <

            $item->quantity

        ) {

            throw new BaseException(
                ErrorCode::INSUFFICIENT_STOCK
            );
        }
    }
}