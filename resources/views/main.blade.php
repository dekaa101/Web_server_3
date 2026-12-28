@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <section class="hero">
        <h1>Добро пожаловать!</h1>
        <p>Рады видеть вас на нашем сайте. Здесь скоро появится список новостей.</p>
        <p>А пока вы можете узнать <a href="{{ route('about') }}">о нас</a>
           или посмотреть наши <a href="{{ route('contacts') }}">контакты</a>.</p>
    </section>
@endsection
