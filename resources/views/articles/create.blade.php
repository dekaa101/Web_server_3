@extends('layouts.app')

@section('title', 'Создать новость')

@section('content')
    <h1>Создать новость</h1>

    <form class="form form--wide" action="{{ route('articles.store') }}" method="POST" novalidate>
        @include('articles._form')

        <button type="submit" class="btn">Создать</button>
        <a href="{{ route('articles.index') }}" class="btn btn--secondary">Отмена</a>
    </form>
@endsection
