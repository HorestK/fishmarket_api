<?php

namespace App\Services;

use App\DTO\Product\IndexDTO;
use App\Models\Product;

class ProductService
{
    public function getProducts(IndexDTO $dto){
        if($dto->isDiscounts) return Product::inDiscounts()->take(10)->get();

        return Product::all();
    }
}
