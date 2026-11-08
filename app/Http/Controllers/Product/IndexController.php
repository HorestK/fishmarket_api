<?php

namespace App\Http\Controllers\Product;

use App\DTO\Product\IndexDTO;
use App\Http\Requests\Product\IndexRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class IndexController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(IndexRequest $request)
    {
        $dto = IndexDTO::fromRequest($request);

        $user = Auth::guard('sanctum')->user();
        $userId = $user ? $user->id : null;

        $products = $this->service->getProducts($dto, $userId);
        return $products->toResourceCollection();
    }
}
