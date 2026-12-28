# Серверная веб-разработка

Для каждой работы создана отдельная ветка. Чтобы открыть проект локально, выполните `git switch lab1` с нужным номером.

- [Лабораторная №1 — Макет Blade](https://github.com/dekaa101/Web_server_3/tree/lab1)
- [Лабораторная №2 — Список новостей](https://github.com/dekaa101/Web_server_3/tree/lab2)
- [Лабораторная №3 — Форма регистрации](https://github.com/dekaa101/Web_server_3/tree/lab3)
- [Лабораторная №4 — Модель и миграция статей](https://github.com/dekaa101/Web_server_3/tree/lab4)
- [Лабораторная №5 — Управление новостями](https://github.com/dekaa101/Web_server_3/tree/lab5)
- [Лабораторная №6 — Регистрация и вход](https://github.com/dekaa101/Web_server_3/tree/lab6)
- [Лабораторная №7 — Роли и права доступа](https://github.com/dekaa101/Web_server_3/tree/lab7)
- [Лабораторная №8 — Письма модератору](https://github.com/dekaa101/Web_server_3/tree/lab8)
- [Лабораторная №9 — Модерация комментариев](https://github.com/dekaa101/Web_server_3/tree/lab9)
- [Лабораторная №10 — Очереди заданий](https://github.com/dekaa101/Web_server_3/tree/lab10)
- [Лабораторная №11 — Оповещения в реальном времени](https://github.com/dekaa101/Web_server_3/tree/lab11)
- [Лабораторная №12 — Уведомления читателей](https://github.com/dekaa101/Web_server_3/tree/lab12)
- [Лабораторная №13 — Кеширование](https://github.com/dekaa101/Web_server_3/tree/lab13)
- [Лабораторная №14 — Планировщик и статистика](https://github.com/dekaa101/Web_server_3/tree/lab14)
- [Лабораторная №15 — REST API](https://github.com/dekaa101/Web_server_3/tree/lab15)

## Настройка

Скопируйте .env.example в .env и задайте свои параметры. Установите зависимости через composer install и создайте ключ командой php artisan key:generate. Для работ с SQLite создайте пустой файл database/database.sqlite и выполните php artisan migrate --seed. Начиная с №7 перед заполнением базы укажите MODERATOR_EMAIL и MODERATOR_PASSWORD. Для работ с package-lock.json выполните npm ci и npm run build. Запустите сервер командой php artisan serve.
