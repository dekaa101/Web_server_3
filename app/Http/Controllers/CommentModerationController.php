<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Support\Facades\Cache;

class CommentModerationController extends Controller
{
    public function index()
    {
        $comments = Comment::where('is_approved', false)
            ->with(['article', 'user'])
            ->oldest()
            ->orderBy('id')
            ->paginate(15);

        return view('comments.moderation', ['comments' => $comments]);
    }

    public function approve(Comment $comment)
    {
        $updated = Comment::whereKey($comment->id)->where('is_approved', false)
            ->update(['is_approved' => true]);
        if ($updated) {
            Cache::forget("articles.show.{$comment->article_id}");
        }

        return redirect()->route('comments.moderation.index')
            ->with('status', $updated ? 'Комментарий одобрен.' : 'Комментарий уже обработан.');
    }

    public function reject(Comment $comment)
    {
        $deleted = Comment::whereKey($comment->id)->where('is_approved', false)->delete();

        return redirect()->route('comments.moderation.index')
            ->with('status', $deleted ? 'Комментарий отклонён.' : 'Комментарий уже обработан.');
    }
}
