@extends('layouts.app')

@section('title', 'Редактировать новость')

@section('content')
    <h1>Редактировать новость</h1>

    <form class="form form--wide" action="{{ route('articles.update', $article) }}" method="POST" novalidate>
        @method('PUT')
        @include('articles._form')

        <button type="submit" class="btn">Сохранить</button>
        <a href="{{ route('articles.show', $article) }}" class="btn btn--secondary">Отмена</a>
    </form>
@endsection
