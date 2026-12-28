<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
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

// Регистрация: GET отдаёт форму, POST принимает и валидирует данные
Route::get('/signin', [AuthController::class, 'create'])->name('signin');
Route::post('/signin', [AuthController::class, 'registration'])->name('signin.registration');

// Новости: все CRUD-маршруты (index, create, store, show, edit, update, destroy)
Route::resource('articles', ArticleController::class);
