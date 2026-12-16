<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Services\RegisterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function __invoke(RegisterRequest $request, RegisterService $service): RedirectResponse
    {
        $user = $service->register($request->toDTO());
        Auth::login($user); // новый пользователь сразу считается вошедшим в систему
        $request->session()->regenerate(); // регенерируется сессия, что помогает защититься от фиксации её идентификатора

        return redirect()->route('home')->with('success', 'Welcome to Laraveler!');
    }
}
