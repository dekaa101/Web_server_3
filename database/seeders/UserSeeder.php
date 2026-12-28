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
        $moderatorRole = Role::where('slug', Role::MODERATOR)->firstOrFail();

        User::updateOrCreate(
            ['email' => env('MODERATOR_EMAIL')],
            [
                'name'     => 'Модератор',
                'password' => env('MODERATOR_PASSWORD'),
                'role_id'  => $moderatorRole->id,
            ]
        );
    }
}
