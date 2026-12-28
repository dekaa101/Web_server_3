<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Права на работу с комментариями.
 * Модератор проходит все проверки раньше — в Gate::before (AuthServiceProvider).
 */
class CommentPolicy
{
    /**
     * Добавлять комментарии может любой авторизованный пользователь (читатель).
     */
    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function delete(User $user, Comment $comment): Response
    {
        return Response::deny('Удалять комментарии может только модератор.');
    }
}
