<?php

namespace App\DTO\User;

use App\Http\Requests\User\LoginRequest;

class LoginDTO
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
    ){}

    public static function fromRequest(LoginRequest $request) : LoginDTO{
        return new self(
            email: $request->validated(['email']),
            password: $request->validated(['password']),
        );
    }
}
