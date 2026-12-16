<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the global props that are shared by default throughout the whole Inertia application, including Laravel controllers and Vue components.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    // Оператор ?-> (null-safe operator) позволяет избежать ошибки при обращении к методу only() в случае отсутствия пользователя
    // Как Vue узнаёт, что пользователь вошёл: HandleInertiaRequests.php добавляет общий prop auth.user к Inertia-ответам. Гость получает null,
    // вошедший пользователь — небольшой набор данных: ID, имя и email.
    // После redirect Inertia запрашивает новую страницу, получает свежие props и Vue обновляет интерфейс layout.
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $request->user()?->only(['id', 'name', 'email']),
            ],
            'flash' => [
                'success' => fn (): ?string => $request->session()->get('success'),
            ],
        ];
    }
}
