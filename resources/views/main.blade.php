@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Новости</h1>

    @if (count($articles) > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Название</th>
                    <th>Превью</th>
                    <th>Описание</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $id => $article)
                    <tr>
                        <td class="nowrap">{{ $article['date'] }}</td>
                        <td>{{ $article['name'] }}</td>
                        <td>
                            <a href="{{ route('galery', $id) }}" title="Открыть полное изображение">
                                <img class="preview" src="{{ asset('images/' . $article['preview_image']) }}"
                                     alt="{{ $article['name'] }}">
                            </a>
                        </td>
                        <td>{{ $article['shortDesc'] ?? \Illuminate\Support\Str::limit($article['desc'] ?? '', 100) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Новостей пока нет.</p>
    @endif
@endsection
