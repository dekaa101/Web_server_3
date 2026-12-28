@extends('layouts.app')

@section('title', $article['name'])

@section('content')
    <p><a href="{{ route('home') }}">&larr; Назад к новостям</a></p>

    <h1>{{ $article['name'] }}</h1>
    <p class="date">{{ $article['date'] }}</p>

    <img class="full-image" src="{{ asset('images/' . $article['full_image']) }}" alt="{{ $article['name'] }}">

    @isset($article['desc'])
        <p>{{ $article['desc'] }}</p>
    @endisset
@endsection
