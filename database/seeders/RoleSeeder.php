<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Заполнение таблицы ролей.
     */
    public function run(): void
    {
        Role::updateOrCreate(['slug' => Role::MODERATOR], ['name' => 'Модератор']);
        Role::updateOrCreate(['slug' => Role::READER], ['name' => 'Читатель']);
    }
}
