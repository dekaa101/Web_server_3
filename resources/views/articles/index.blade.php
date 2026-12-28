@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <div class="page-head">
        <h1>Новости</h1>
        @can('create', App\Models\Article::class)
            <a href="{{ route('articles.create') }}" class="btn">Создать новость</a>
        @endcan
    </div>

    @forelse ($articles as $article)
        <article class="card">
            <a href="{{ route('articles.show', $article) }}">
                <img class="card__image" src="{{ asset('images/' . $article->preview_image) }}" alt="{{ $article->name }}">
            </a>
            <div class="card__body">
                <p class="date">{{ $article->date->format('d.m.Y') }}</p>
                <h2 class="card__title">
                    <a href="{{ route('articles.show', $article) }}">{{ $article->name }}</a>
                </h2>
                <p>{{ $article->short_desc ?? \Illuminate\Support\Str::limit($article->desc, 150) }}</p>
                @can('update', $article)
                <div class="actions">
                    <a href="{{ route('articles.edit', $article) }}" class="btn btn--small btn--secondary">Редактировать</a>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST"
                          onsubmit="return confirm('Удалить новость?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn--small btn--danger">Удалить</button>
                    </form>
                </div>
                @endcan
            </div>
        </article>
    @empty
        <p>Новостей пока нет.</p>
    @endforelse

    {{ $articles->links('pagination::default') }}
@endsection
