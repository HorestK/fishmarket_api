<?php

namespace App\Http\Controllers\User;

use App\DTO\User\LoginDTO;
use App\Http\Requests\User\LoginRequest;
use Illuminate\Support\Facades\Log;

class LoginController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(LoginRequest $request)
    {
        $dto = LoginDTO::fromRequest($request);

        try{
            $user = $this->service->login($dto);
            return $user->toResource();
        }catch(\Exception $e){
            Log::error('Failed to login user: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to login user'], 500);
        }
    }
}
