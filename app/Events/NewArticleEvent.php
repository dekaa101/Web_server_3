<?php

namespace App\Events;

use App\Models\Article;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class NewArticleEvent implements ShouldBroadcast
{
    private array $article;

    public function __construct(Article $article)
    {
        $this->article = [
            'id' => $article->id,
            'name' => $article->name,
            'url' => route('articles.show', $article, absolute: false),
        ];
    }

    public function broadcastOn(): Channel
    {
        return new Channel('articles');
    }

    public function broadcastWith(): array
    {
        return ['article' => $this->article];
    }
}
