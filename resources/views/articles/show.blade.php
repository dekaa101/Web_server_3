@extends('layouts.app')

@section('title', $article->name)

@section('content')
    <p><a href="{{ route('articles.index') }}">&larr; Ко всем новостям</a></p>

    <h1>{{ $article->name }}</h1>
    <p class="date">{{ $article->date->format('d.m.Y') }}</p>

    <img class="full-image" src="{{ asset('images/' . $article->full_image) }}" alt="{{ $article->name }}">

    @if ($article->short_desc)
        <p><strong>{{ $article->short_desc }}</strong></p>
    @endif
    <p>{{ $article->desc }}</p>

    <div class="actions">
        @can('update', $article)
            <a href="{{ route('articles.edit', $article) }}" class="btn btn--secondary">Редактировать</a>
        @endcan
        @can('delete', $article)
            <form action="{{ route('articles.destroy', $article) }}" method="POST"
                  onsubmit="return confirm('Удалить новость?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--danger">Удалить</button>
            </form>
        @endcan
    </div>

    <section class="comments" id="comments">
        <h2>Комментарии ({{ $comments->count() }})</h2>

        @forelse ($comments as $comment)
            <div class="comment">
                <div class="comment__head">
                    <strong>{{ $comment->author->name }}</strong>
                    <span class="date">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                </div>
                <p class="comment__text">{{ $comment->text }}</p>
                @can('update', $comment)
                    <a href="{{ route('comments.edit', $comment) }}" class="btn btn--small btn--secondary">
                        Редактировать
                    </a>
                @endcan
                @can('delete', $comment)
                    <form action="{{ route('comments.destroy', $comment) }}" method="POST"
                          onsubmit="return confirm('Удалить комментарий?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn--small btn--danger">Удалить</button>
                    </form>
                @endcan
            </div>
        @empty
            <p>Комментариев пока нет.</p>
        @endforelse

        @auth
            @can('create', App\Models\Comment::class)
                <form class="form form--wide" action="{{ route('comments.store', $article) }}" method="POST" novalidate>
                    @csrf
                    <div class="form__group">
                        <label for="text">Ваш комментарий</label>
                        <textarea id="text" name="text" rows="4"
                                  class="@error('text') is-invalid @enderror">{{ old('text') }}</textarea>
                        @error('text')
                            <div class="form__error">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn">Отправить</button>
                </form>
            @endcan
        @else
            <p><a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.</p>
        @endauth
    </section>
@endsection
