<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Сохранение модератора в таблице пользователей.
     * Email и пароль берутся из .env (MODERATOR_EMAIL, MODERATOR_PASSWORD).
     */
    public function run(): void
    {
        if (!env('MODERATOR_PASSWORD')) {
            throw new \RuntimeException('Укажите MODERATOR_PASSWORD в .env перед запуском сидера.');
        }

        $moderatorRole = Role::where('slug', Role::MODERATOR)->firstOrFail();

        User::updateOrCreate(
            ['email' => env('MODERATOR_EMAIL', 'moderator@example.com')],
            [
                'name'     => 'Модератор',
                'password' => env('MODERATOR_PASSWORD'),
                'role_id'  => $moderatorRole->id,
            ]
        );
    }
}
