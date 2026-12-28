<?php

namespace App\Services;

use App\DTO\User\LoginDTO;
use App\DTO\User\RegisterDTO;
use App\Http\Requests\User\RegisterRequest;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserService
{
    public function register(RegisterDTO $dto): User{
        $data = [
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $dto->password,
        ];

        $user = null;
        DB::transaction( function () use (&$user, $data) {
            $user = User::create($data);
        } );

        auth()->login($user);
        return $user;
    }

    public function login(LoginDTO $dto): User{
        $data = [
            'email' => $dto->email,
            'password' => $dto->password,
        ];

        $user = null;
        if(Auth::attempt($data)){
            session()->regenerate();
            return Auth::user();
        }
        else throw new \Exception("Wrong email or password");
    }

    public function likeProduct(User $user, Product $product){
        try{
            DB::transaction(function () use ($user, $product){
                $user->likes()->toggle($product);
            });
            return true;
        }catch(\Exception $e){
            Log::error('Failed to like product: ' . $e->getMessage());
            return false;
        }
    }

    public function wishlistProduct(int $userId){
        $query = Product::query();

        $query->whereHas('likers', function ($query) use ($userId){
            $query->where('user_id', $userId);
        });

        $query->withExists(['likers' => function ($query) use ($userId) {
            $query->where('likes.user_id', $userId);
        }]);

        return $query->get();
    }
}
