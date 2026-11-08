<?php

namespace App\Http\Controllers\User;

use App\DTO\User\RegisterDTO;
use App\Http\Requests\User\RegisterRequest;
use Illuminate\Support\Facades\Log;

class RegisterController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(RegisterRequest $request)
    {
        $dto = RegisterDto::fromRequest($request);

        try{
            $user = $this->service->register($dto);
            return $user->toResource();
        }catch (\Exception $exception){
            Log::error('Failed to create user: ' . $exception->getMessage());
            return response(['message' => 'Failed to register'], 500);
        }
    }
}
