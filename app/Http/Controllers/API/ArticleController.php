<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Картинки, которые можно выбрать для новости: превью => полное изображение.
     */
    private const IMAGES = [
        'preview.jpg'   => 'full.jpeg',
        'preview_2.jpg' => 'full_2.jpeg',
    ];

    /**
     * Список новостей с пагинацией.
     */
    public function index()
    {
        Gate::authorize('viewAny', Article::class);

        $page = max(1, request()->integer('page', 1));
        $version = Cache::rememberForever('articles.index.version', fn () => (string) Str::uuid());
        $articles = Cache::remember("articles.index.$version.$page", 600, fn () =>
            Article::orderByDesc('date')->orderByDesc('id')->paginate(5, ['*'], 'page', $page)
        );
        $articles->withPath(request()->url());

        return response()->json($articles);
    }

    /**
     * Сохранение новой новости.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $data = $this->validateArticle($request);

        $authorId = $request->user()->id;
        $article = DB::transaction(function () use ($data, $authorId) {
            $article = Article::create($data);
            Bus::dispatch(new VeryLongJob($article));
            event(new NewArticleEvent($article));
            User::whereKeyNot($authorId)
                ->whereRelation('role', 'slug', Role::READER)
                ->chunkById(100, function ($readers) use ($article) {
                    Notification::send($readers, new NewArticleNotification($article));
                });

            return $article;
        });

        Cache::forget('articles.index.version');

        return response()->json(['article' => $article, 'message' => 'Новость создана.'], 201)
            ->header('Location', route('articles.show', $article));
    }

    /**
     * Просмотр одной новости.
     */
    public function show(Article $article)
    {
        Gate::authorize('view', $article);

        $viewData = Cache::rememberForever("articles.show.{$article->id}", fn () => [
            'article'  => $article,
            'comments' => $article->comments()->where('is_approved', true)->with('user:id,name')->latest()->get(),
        ]);

        return response()->json($viewData);
    }

    /**
     * Сохранение изменений новости.
     */
    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $data = $this->validateArticle($request);

        $article->update($data);
        Cache::flush();

        return response()->json(['article' => $article, 'message' => 'Новость обновлена.']);
    }

    /**
     * Удаление новости.
     */
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();
        Cache::flush();

        return response()->noContent();
    }

    /**
     * Валидация данных формы (используется при создании и редактировании).
     */
    private function validateArticle(Request $request): array
    {
        $data = $request->validate([
            'date'          => ['required', 'date'],
            'name'          => ['required', 'string', 'min:3', 'max:255'],
            'short_desc'    => ['nullable', 'string', 'max:255'],
            'desc'          => ['required', 'string', 'min:10'],
            'preview_image' => ['required', 'in:' . implode(',', array_keys(self::IMAGES))],
        ], [
            'date.required'          => 'Укажите дату.',
            'date.date'              => 'Введите корректную дату.',
            'name.required'          => 'Введите название.',
            'name.min'               => 'Название должно содержать не менее :min символов.',
            'name.max'               => 'Название не должно превышать :max символов.',
            'short_desc.max'         => 'Краткое описание не должно превышать :max символов.',
            'desc.required'          => 'Введите текст новости.',
            'desc.min'               => 'Текст новости должен содержать не менее :min символов.',
            'preview_image.required' => 'Выберите картинку.',
            'preview_image.in'       => 'Выберите картинку из списка.',
        ]);

        $data['full_image'] = self::IMAGES[$data['preview_image']];

        return $data;
    }
}
