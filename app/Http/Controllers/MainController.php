<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    /**
     * Читает статьи из public/articles.json.
     */
    private function getArticles(): array
    {
        $json = file_get_contents(public_path('articles.json'));

        return json_decode($json, true) ?? [];
    }

    /**
     * Главная страница: получает данные из json и отправляет их в представление.
     */
    public function index()
    {
        $articles = $this->getArticles();

        return view('main', ['articles' => $articles]);
    }

    /**
     * Страница galery: показывает full_image выбранной статьи.
     */
    public function galery(int $id)
    {
        $articles = $this->getArticles();

        abort_unless(isset($articles[$id]), 404);

        return view('galery', ['article' => $articles[$id]]);
    }
}
