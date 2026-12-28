@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    @forelse ($articles as $article)
        <article class="card">
            <img class="card__image" src="{{ asset('images/' . $article->preview_image) }}" alt="{{ $article->name }}">
            <div class="card__body">
                <p class="date">{{ $article->date->format('d.m.Y') }}</p>
                <h2 class="card__title">{{ $article->name }}</h2>
                <p>{{ $article->short_desc ?? \Illuminate\Support\Str::limit($article->desc, 150) }}</p>
            </div>
        </article>
    @empty
        <p>Новостей пока нет.</p>
    @endforelse
@endsection
