@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>

    <form class="form" action="{{ route('signup.store') }}" method="POST" novalidate>
        @csrf

        <div class="form__group">
            <label for="name">Имя</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   class="@error('name') is-invalid @enderror">
            @error('name')
                <div class="form__error">{{ $message }}</div>
            @enderror
        </div>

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
            <label for="password_confirmation">Повторите пароль</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
        </div>

        <button type="submit" class="btn">Зарегистрироваться</button>
        <p>Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
    </form>
@endsection
