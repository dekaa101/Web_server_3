@extends('layouts.app')

@section('title', 'Редактировать комментарий')

@section('content')
    <h1>Редактировать комментарий</h1>

    <form class="form form--wide" action="{{ route('comments.update', $comment) }}" method="POST" novalidate>
        @csrf
        @method('PATCH')

        <div class="form__group">
            <label for="text">Комментарий</label>
            <textarea id="text" name="text" rows="4"
                      class="@error('text') is-invalid @enderror">{{ old('text', $comment->text) }}</textarea>
            @error('text')
                <div class="form__error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Сохранить</button>
        <a href="{{ route('articles.show', $comment->article_id) }}#comments" class="btn btn--secondary">Отмена</a>
    </form>
@endsection
