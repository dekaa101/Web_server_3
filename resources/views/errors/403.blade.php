@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <h1>Доступ запрещён</h1>

    {{-- Сообщение из Response::deny() политики или шлюза --}}
    <div class="alert alert--error">
        {{ $exception->getMessage() ?: 'У вас нет прав для выполнения этого действия.' }}
    </div>

    <p><a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}">&larr; Вернуться назад</a></p>
@endsection
