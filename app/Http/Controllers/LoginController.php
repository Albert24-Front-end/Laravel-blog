<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\LoginService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * @throws \Exception
     */
    public function __invoke(LoginRequest $request, LoginService $service): RedirectResponse
    {
        try {
            if (!$service->login($request->toDTO())) {
                throw ValidationException::withMessages([
                    'email' => 'invalid credentials',
                ]);
            }
            $request->session()->regenerate();
            // intended(route('xyz')) - перенаправляем на защищенную ранее запрошенную страницу в рамках сессии
            return redirect()->intended(route('home'))->with('success', 'Welcome back to Laraveler!');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Throwable $th) {
            // Ошибочные данные контроллер преобразует в ошибку валидации поля email, которую Inertia может показать форме.
            throw ValidationException::withMessages([
                'email' => 'invalid credentials',
            ]);
        }
    }
}
