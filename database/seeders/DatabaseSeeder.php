<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,  // роли: модератор и читатель
            UserSeeder::class,  // пользователь-модератор
        ]);

        $articles = Article::factory(20)->create();
        $moderator = User::whereRelation('role', 'slug', Role::MODERATOR)->firstOrFail();

        foreach ($articles->take(5) as $article) {
            Comment::factory()->count(2)->for($article)->for($moderator, 'author')->create();
        }
    }
}
