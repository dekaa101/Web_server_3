@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
    <h1>Контакты</h1>

    @if (count($contacts) > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Тип</th>
                    <th>Значение</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contacts as $contact)
                    <tr>
                        <td>{{ $contact['title'] }}</td>
                        <td>
                            @if (!empty($contact['link']))
                                <a href="{{ $contact['link'] }}">{{ $contact['value'] }}</a>
                            @else
                                {{ $contact['value'] }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Контакты пока не добавлены.</p>
    @endif
@endsection
