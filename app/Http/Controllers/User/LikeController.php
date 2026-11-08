<?php

namespace App\Http\Controllers\User;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LikeController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, User $user, Product $product)
    {
        try{
            $this->service->likeProduct($user, $product);
            return response()->json(['message' => 'Liked'], 200);
        } catch (\Exception $exception){
            Log::error('Failed to like product: ' . $exception->getMessage());
            return response()->json(['message' => 'Failed to like product'], 500);
        }
    }
}
