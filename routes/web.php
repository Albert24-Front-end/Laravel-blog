<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('welcome');
Route::get('/home', [PostController::class, 'index'])->name('home');

// Route::resource('posts', PostController::class)->only(['store', 'edit', 'update', 'destroy']); - краткий аналог
Route::middleware('auth')->group(function () {
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}/delete', [PostController::class, 'destroy'])->name('posts.destroy');
});

Route::prefix('auth')->group(function () {
    Route::middleware('guest')->group(function () {
        // Route::inertia(...) отдаёт Vue-страницы Auth/Register и Auth/Login напрямую, без запуска контроллера аутентификации — он только открывает форму.
        Route::inertia('/register', 'Auth/Register')->name('auth.register');
        Route::post('/register', RegisterController::class)->name('register');
        Route::inertia('/login', 'Auth/Login')->name('auth.login');
        Route::post('/login', LoginController::class)->middleware('throttle:5,1')->name('login');
    });
    Route::post('/logout', LogoutController::class)->middleware('auth')->name('logout');
});


// Регистрация и вход реализованы как веб-аутентификация Laravel через сессию, а Inertia связывает серверные маршруты с Vue-страницами.
// PostPolicy.php, который приложен к запросу, управляет правами на конкретные посты
// Vue useForm
//  → Inertia POST
//  → web route и middleware
//  → Form Request: нормализация, проверка, ошибки
//  → DTO: проверенные данные
//  → Controller: координация и redirect
//  → Service: операция с пользователем и Auth
//  → Laravel session guard
//  → redirect
//  → Inertia получает страницу и shared props
//  → Vue видит auth.user
