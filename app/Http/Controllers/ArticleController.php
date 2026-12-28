<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    /**
     * Список новостей из базы данных.
     */
    public function index()
    {
        $articles = Article::orderByDesc('date')->get();

        return view('articles.index', ['articles' => $articles]);
    }
}
