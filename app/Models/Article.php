<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'name',
        'short_desc',
        'desc',
        'preview_image',
        'full_image',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Комментарии к новости.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
