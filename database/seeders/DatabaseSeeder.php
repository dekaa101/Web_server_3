<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,  // роли: модератор и читатель
            UserSeeder::class,  // пользователь-модератор
        ]);

        // Вызов фабрики: 20 новостей с фейковыми данными
        Article::factory(20)->create();
    }
}
