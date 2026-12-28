@extends('layouts.app')

@section('title', $article->name)

@section('content')
    <p><a href="{{ route('articles.index') }}">&larr; Ко всем новостям</a></p>

    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    <h1>{{ $article->name }}</h1>
    <p class="date">{{ $article->date->format('d.m.Y') }}</p>

    <img class="full-image" src="{{ asset('images/' . $article->full_image) }}" alt="{{ $article->name }}">

    @if ($article->short_desc)
        <p><strong>{{ $article->short_desc }}</strong></p>
    @endif
    <p>{{ $article->desc }}</p>

    <div class="actions">
        <a href="{{ route('articles.edit', $article) }}" class="btn btn--secondary">Редактировать</a>
        <form action="{{ route('articles.destroy', $article) }}" method="POST"
              onsubmit="return confirm('Удалить новость?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn--danger">Удалить</button>
        </form>
    </div>
@endsection
