<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function read(Request $request, string $notification)
    {
        $notification = $request->user()->notifications()->findOrFail($notification);
        $notification->markAsRead();

        $article = Article::find($notification->data['article_id']);

        return $article
            ? redirect()->route('articles.show', $article)
            : redirect()->route('articles.index')->with('status', 'Эта новость была удалена.');
    }
}
