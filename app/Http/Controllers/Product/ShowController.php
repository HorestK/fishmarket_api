<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ShowController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Product $product)
    {
        try{
            return $product->toResource();
        }catch(\Exception $e){
            Log::error('Failed to fetch product: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to fetch product'
            ], 500);
        }
    }
}
