<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Права на работу с комментариями.
 * Модератор проходит все проверки раньше — в Gate::before (AuthServiceProvider).
 */
class CommentPolicy
{
    /**
     * У модератора есть доступ через Gate::before, читателю доступна публикация.
     */
    public function create(User $user): Response
    {
        return $user->hasRole(Role::READER)
            ? Response::allow()
            : Response::deny('Добавлять комментарии может читатель или модератор.');
    }

    public function update(User $user, Comment $comment): Response
    {
        return $user->id === $comment->user_id
            ? Response::allow()
            : Response::deny('Редактировать комментарий может его автор или модератор.');
    }

    public function delete(User $user, Comment $comment): Response
    {
        return $user->id === $comment->user_id
            ? Response::allow()
            : Response::deny('Удалять комментарий может его автор или модератор.');
    }
}
