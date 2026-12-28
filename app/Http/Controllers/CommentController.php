<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    /**
     * Добавление комментария к новости.
     */
    public function store(Request $request, Article $article)
    {
        Gate::authorize('create', Comment::class);

        $data = $this->validateComment($request);

        $article->comments()->create([
            'user_id' => $request->user()->id,
            'text'    => $data['text'],
        ]);

        return redirect()->to(route('articles.show', $article) . '#comments')
            ->with('status', 'Комментарий ожидает модерации.');
    }

    public function edit(Comment $comment)
    {
        return view('comments.edit', ['comment' => $comment]);
    }

    public function update(Request $request, Comment $comment)
    {
        $comment->update($this->validateComment($request));
        Cache::forget("articles.show.{$comment->article_id}");

        return redirect()->to(route('articles.show', $comment->article_id) . '#comments')
            ->with('status', 'Комментарий обновлён.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);

        $article = $comment->article;
        $comment->delete();
        Cache::forget("articles.show.{$article->id}");

        return redirect()->to(route('articles.show', $article) . '#comments')
            ->with('status', 'Комментарий удалён.');
    }

    private function validateComment(Request $request): array
    {
        return $request->validate([
            'text' => ['required', 'string', 'min:2', 'max:1000'],
        ], [
            'text.required' => 'Введите текст комментария.',
            'text.min'      => 'Комментарий должен содержать не менее :min символов.',
            'text.max'      => 'Комментарий не должен превышать :max символов.',
        ]);
    }
}
