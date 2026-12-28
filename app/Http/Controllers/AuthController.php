<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Отдаёт форму регистрации.
     */
    public function create()
    {
        return view('auth.signup');
    }

    /**
     * Валидирует данные и сохраняет нового пользователя в БД,
     * затем перенаправляет на форму авторизации.
     */
    public function registration(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:255', 'confirmed'],
        ], [
            'name.required'      => 'Введите имя.',
            'name.min'           => 'Имя должно содержать не менее :min символов.',
            'name.max'           => 'Имя не должно превышать :max символов.',
            'email.required'     => 'Введите email.',
            'email.email'        => 'Введите корректный email.',
            'email.unique'       => 'Пользователь с таким email уже зарегистрирован.',
            'password.required'  => 'Введите пароль.',
            'password.min'       => 'Пароль должен содержать не менее :min символов.',
            'password.confirmed' => 'Пароли не совпадают.',
        ]);

        // Новый пользователь получает роль «читатель».
        // Пароль хешируется автоматически (cast 'hashed' в модели User)
        $data['role_id'] = Role::where('slug', Role::READER)->value('id');
        User::create($data);

        return redirect()->route('login')
            ->with('status', 'Регистрация прошла успешно. Войдите, используя свой email и пароль.');
    }

    /**
     * Отдаёт форму авторизации.
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Аутентификация: проверка email и пароля, создание токена Sanctum,
     * перенаправление на главную.
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Введите email.',
            'email.email'       => 'Введите корректный email.',
            'password.required' => 'Введите пароль.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Неверный email или пароль.'])
                ->onlyInput('email');
        }

        // Защита от фиксации сессии
        $request->session()->regenerate();

        // Присваиваем пользователю токен аутентификации Sanctum
        $token = $request->user()->createToken('auth_token')->plainTextToken;
        $request->session()->put('api_token', $token);

        return redirect()->route('home')
            ->with('status', 'Вы вошли в систему.');
    }

    /**
     * Выход: удаление токенов, аннулирование сессии, обновление CSRF-токена.
     */
    public function logout(Request $request)
    {
        // Удаляем токены аутентификации пользователя
        $request->user()->tokens()->delete();

        Auth::guard('web')->logout();

        // Аннулируем сессию и обновляем CSRF-токен
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
