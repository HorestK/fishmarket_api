<?php

namespace App\Http\Controllers\User;

use App\Services\UserService;

class BaseController
{
    public $service;

    public function __construct(UserService $service){
        $this->service = $service;
    }
}
