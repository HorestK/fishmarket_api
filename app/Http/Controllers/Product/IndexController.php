<?php

namespace App\Http\Controllers\Product;

use App\DTO\Product\IndexDTO;
use App\Http\Requests\Product\IndexRequest;

class IndexController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(IndexRequest $request)
    {
        $dto = IndexDTO::fromRequest($request);
        $products = $this->service->getProducts($dto);
        return $products->toResourceCollection();
    }
}
