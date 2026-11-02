<?php
namespace App\DTO\Product;

use App\Http\Requests\Product\IndexRequest;

class IndexDTO{
    public function __construct(
        public readonly null|bool $isDiscounts
    ){}

    public static function fromRequest(IndexRequest $request){
        return new self(
            isDiscounts: $request->boolean('is_discounts'),
        );
    }
}
