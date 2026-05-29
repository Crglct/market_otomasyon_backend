<?php

namespace App\Services;
use App\Exceptions\BaseException;
use App\Enums\ErrorCode;
use App\Models\Brand;

class BrandService
{
    public function index()
    {
        return Brand::all();
    }

    public function store(array $data)
    {

        return Brand::create([

            'name' => $data['name']
        ]);
    }

    public function delete($id)
    {
        $brand =
            Brand::findOrFail($id);

        if ($brand->products()->exists()) {

            throw new BaseException(
                ErrorCode::BAD_REQUEST
            );
        }

        $brand->delete();

        return true;
    }
}