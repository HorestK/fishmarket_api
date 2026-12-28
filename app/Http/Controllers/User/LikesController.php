<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LikesController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, User $user)
    {
        try{
            return $this->service->wishlistProduct($user->id)->toResourceCollection();
        }catch (\Exception $exception){
            Log::error('Failed to get likes: ' . $exception->getMessage());
            return response()->json(['message' => 'Failed to get likes'], 500);
        }
    }
}
