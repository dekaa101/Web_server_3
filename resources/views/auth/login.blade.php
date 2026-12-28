@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>

    <form class="form" action="{{ route('login.authenticate') }}" method="POST" novalidate>
        @csrf

        <div class="form__group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="@error('email') is-invalid @enderror">
            @error('email')
                <div class="form__error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form__group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password"
                   class="@error('password') is-invalid @enderror">
            @error('password')
                <div class="form__error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form__group">
            <label class="checkbox">
                <input type="checkbox" name="remember" value="1"> Запомнить меня
            </label>
        </div>

        <button type="submit" class="btn">Войти</button>
        <p>Нет аккаунта? <a href="{{ route('signup') }}">Зарегистрироваться</a></p>
    </form>
@endsection
