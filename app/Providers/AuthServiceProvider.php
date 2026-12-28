<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use App\Policies\CommentPolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Сопоставление моделей и политик.
     */
    protected array $policies = [
        Article::class => ArticlePolicy::class,
        Comment::class => CommentPolicy::class,
    ];

    public function boot(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }

        // Хук шлюза: проверяется прежде всех остальных проверок..
        // null означает «решения нет» — дальше проверяет политика.
        Gate::before(function (User $user) {
            return $user->isModerator() ? true : null;
        });

        // Шлюз защищает редактирование комментариев и скрывает ссылку на форму.
        // Сюда доходят только не-модераторы, поэтому — отказ со своим сообщением.
        Gate::define('moderator', function (User $user) {
            return Response::deny('Это действие доступно только модератору.');
        });
    }
}
