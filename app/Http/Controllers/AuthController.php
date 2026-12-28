<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Отдаёт страницу с формой регистрации.
     */
    public function create()
    {
        return view('auth.signin');
    }

    /**
     * Валидирует данные формы и возвращает их в виде JSON.
     */
    public function registration(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
        ], [
            'name.required'     => 'Введите имя.',
            'name.min'          => 'Имя должно содержать не менее :min символов.',
            'name.max'          => 'Имя не должно превышать :max символов.',
            'email.required'    => 'Введите email.',
            'email.email'       => 'Введите корректный email.',
            'email.max'         => 'Email не должен превышать :max символов.',
            'password.required' => 'Введите пароль.',
            'password.min'      => 'Пароль должен содержать не менее :min символов.',
            'password.max'      => 'Пароль не должен превышать :max символов.',
        ]);

        return response()->json([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => $validated['password'],
        ], 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
