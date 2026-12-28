<?php

use App\Http\Controllers\API\ArticleController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\CommentModerationController;
use App\Http\Controllers\API\NotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/signup', [AuthController::class, 'registration'])->name('signup.store');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
});

Route::apiResource('articles', ArticleController::class)->only(['index', 'show'])
    ->middlewareFor('show', 'article.view');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::apiResource('articles', ArticleController::class)->only(['store', 'update', 'destroy']);

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])
        ->whereUuid('notification')->name('notifications.read');

    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])
        ->middleware('can:moderator')->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::middleware('can:moderator')->prefix('moderation/comments')->name('comments.moderation.')->group(function () {
        Route::get('/', [CommentModerationController::class, 'index'])->name('index');
        Route::patch('/{comment}', [CommentModerationController::class, 'approve'])->name('approve');
        Route::delete('/{comment}', [CommentModerationController::class, 'reject'])->name('reject');
    });
});
