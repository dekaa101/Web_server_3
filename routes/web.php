<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentModerationController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// Главная страница: вызывается метод index контроллера MainController
Route::get('/', [MainController::class, 'index'])->name('home');

// Галерея: полное изображение статьи
Route::get('/galery/{id}', [MainController::class, 'galery'])
    ->whereNumber('id')
    ->name('galery');

// Страница "О нас"
Route::get('/about', function () {
    return view('about');
})->name('about');

// Страница "Контакты": массив данных передаётся в представление методом view
Route::get('/contacts', function () {
    $contacts = [
        ['title' => 'Адрес',   'value' => 'г. Москва, ул. Примерная, д. 1'],
        ['title' => 'Телефон', 'value' => '+7 (900) 000-00-00', 'link' => 'tel:+79000000000'],
        ['title' => 'Email',   'value' => 'info@example.com',   'link' => 'mailto:info@example.com'],
        ['title' => 'Telegram','value' => '@example',            'link' => 'https://t.me/example'],
        ['title' => 'Режим работы', 'value' => 'Пн–Пт, 9:00–18:00'],
    ];

    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');

// Регистрация и вход доступны только гостям
Route::middleware('guest')->group(function () {
    Route::get('/signup', [AuthController::class, 'create'])->name('signup');
    Route::post('/signup', [AuthController::class, 'registration'])->name('signup.store');

    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
});

// Действия, доступные только авторизованным пользователям
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])
        ->whereUuid('notification')->name('notifications.read');

    // Создание, редактирование и удаление новостей (права проверяет ArticlePolicy)
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);

    // Комментарии (права проверяет CommentPolicy)
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])
        ->middleware('can:moderator')->name('comments.edit');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])
        ->middleware('can:moderator')->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::middleware('can:moderator')->prefix('moderation/comments')->name('comments.moderation.')->group(function () {
        Route::get('/', [CommentModerationController::class, 'index'])->name('index');
        Route::patch('/{comment}', [CommentModerationController::class, 'approve'])->name('approve');
        Route::delete('/{comment}', [CommentModerationController::class, 'reject'])->name('reject');
    });
});

// Новости: просмотр доступен всем
// (объявлен после группы, чтобы /articles/create не попадал в /articles/{article})
Route::resource('articles', ArticleController::class)->only(['index', 'show'])
    ->middlewareFor('show', 'article.view');
