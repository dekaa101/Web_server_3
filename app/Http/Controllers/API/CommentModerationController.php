<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

use App\Models\Comment;
use Illuminate\Support\Facades\Cache;

class CommentModerationController extends Controller
{
    public function index()
    {
        $comments = Comment::where('is_approved', false)
            ->with(['article:id,name', 'user:id,name'])
            ->oldest()
            ->orderBy('id')
            ->paginate(15);

        return response()->json($comments);
    }

    public function approve(Comment $comment)
    {
        $updated = Comment::whereKey($comment->id)->where('is_approved', false)
            ->update(['is_approved' => true]);
        if ($updated) {
            Cache::forget("articles.show.{$comment->article_id}");
        }

        return response()->json(
            ['message' => $updated ? 'Комментарий одобрен.' : 'Комментарий уже обработан.'],
            $updated ? 200 : 409,
        );
    }

    public function reject(Comment $comment)
    {
        $deleted = Comment::whereKey($comment->id)->where('is_approved', false)->delete();

        return response()->json(
            ['message' => $deleted ? 'Комментарий отклонён.' : 'Комментарий уже обработан.'],
            $deleted ? 200 : 409,
        );
    }
}
