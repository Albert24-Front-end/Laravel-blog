<?php

namespace App\Services;

use App\Data\Auth\LoginData;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginService
{
    public function login(LoginData $data): bool
    {
        // Auth::attempt ищет юзера по email через настроенный Eloquent provider и проверяет credentials в БД,
        // сравнивая введенный пароль с сохраненным хэшем, и аутентифицирует юзера, Sanctum-токен не нужен
        return Auth::attempt([
            'email' => $data->email,
            'password' => $data->password,
        ]);

        // что можно добавить: двухфакторная аутентификация, аудит попыток входа, блокировка учетных записей, дополнительные проверки
    }
}
