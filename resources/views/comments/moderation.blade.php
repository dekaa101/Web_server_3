@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Модерация комментариев</h1>

    @forelse ($comments as $comment)
        <article class="comment">
            <div class="comment__head">
                <strong>{{ $comment->user->name }}</strong>
                <a href="{{ route('articles.show', $comment->article) }}">{{ $comment->article->name }}</a>
            </div>
            <p class="comment__text">{{ $comment->text }}</p>
            <div class="actions">
                <form action="{{ route('comments.moderation.approve', $comment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn" type="submit">Принять</button>
                </form>
                <form action="{{ route('comments.moderation.reject', $comment) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn--danger" type="submit">Отклонить</button>
                </form>
            </div>
        </article>
    @empty
        <p>Нет комментариев, ожидающих модерации.</p>
    @endforelse

    {{ $comments->links('pagination::default') }}
@endsection
