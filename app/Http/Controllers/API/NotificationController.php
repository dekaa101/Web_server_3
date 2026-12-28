<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $unread = $request->user()->unreadNotifications();

        return response()->json($unread->paginate(20));
    }

    public function read(Request $request, string $notification)
    {
        $notification = $request->user()->notifications()->findOrFail($notification);
        $notification->markAsRead();
        $article = Article::findOrFail($notification->data['article_id']);

        return response()->json(['article_url' => route('articles.show', $article)]);
    }
}
