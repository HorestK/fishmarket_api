<?php

namespace App\Services;

use App\DTO\Product\IndexDTO;
use App\Models\Product;

class ProductService
{
    public function getProducts(IndexDTO $dto, int|null $userId){
        if ($dto->isDiscounts) {
            $query = Product::inDiscounts()->take(10);
        } else {
            $query = Product::query();
        }

        if ($userId) {
            $query->withExists(['likers' => function ($query) use ($userId) {
                $query->where('likes.user_id', $userId);
            }]);
        }

        return $query->get();
    }
}
