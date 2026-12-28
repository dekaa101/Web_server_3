<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Новая статья</title></head>
<body>
    <h1>{{ $article->name }}</h1>
    <p>Дата публикации: {{ $article->date->format('d.m.Y') }}</p>
    @if ($article->short_desc)
        <p>{{ $article->short_desc }}</p>
    @endif
    <p><a href="{{ route('articles.show', $article) }}">Открыть статью</a></p>
</body>
</html>
