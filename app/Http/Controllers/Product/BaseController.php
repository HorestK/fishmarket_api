<?php

namespace App\Http\Controllers\Product;

use App\Services\ProductService;

class BaseController
{
    protected $service;

    public function __construct(ProductService $service){
        $this->service = $service;
    }
}
