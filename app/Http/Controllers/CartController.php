<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartResource;

class CartController extends Controller
{
    protected CartService $service;

    public function __construct(CartService $service)
    {
        $this->service = $service;
    }

    public function add(AddToCartRequest $request)
    {
        $cart = $this->service->add($request->validated());

        return response()->json([
            'success' => true,
            'data' => new CartResource($cart)
        ]);
    }


    public function index()
    {
        $cart = $this->service->get();

        return response()->json([
            'success' => true,
            'data' => CartResource::collection($cart)
        ]);
    }

    public function update(UpdateCartItemRequest $request, $id)
    {
        $cart = $this->service->update(
            $id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'data' => new CartResource($cart)
        ]);
    }

    public function destroy($id)
    {
        $this->service->remove($id);

        return response()->json([
            'success' => true,
            'message' => 'Sepetten silindi'
        ]);
    }

    public function clear()
    {
        $this->service->clear();

        return response()->json([
            'success' => true,
            'message' => 'Sepet temizlendi'
        ]);
    }

}
