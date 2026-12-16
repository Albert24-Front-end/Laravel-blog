<?php

namespace App\Services;

use App\Data\Auth\RegistrationData;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;

class RegisterService
{
    public function register(RegistrationData $data): User
    {
        $user = User::create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => Hash::make($data->password),
        ]);
        event(new Registered($user));

        return $user;
    }
}
