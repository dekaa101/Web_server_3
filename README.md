Кеш хранит готовые данные для повторного использования. При первом открытии Laravel собирает данные страницы, а при следующем может взять уже сохранённый результат.
- Миграция создаёт таблицу cache, а .env выбирает базу как место хранения кеша. [Миграция (line 11)](database/migrations/10_cache.php#L11) · [Настройки (line 16)](.env.example#L16)
- ArticleController::index() кеширует каждую страницу списка на 10 минут. При создании статьи store() сбрасывает версию списка, чтобы обновились все страницы. [Кеш списка (line 38)](app/Http/Controllers/ArticleController.php#L38) · [Сброс версии (line 79)](app/Http/Controllers/ArticleController.php#L79)
- ArticleController::show() кеширует статью и её одобренные комментарии без срока истечения. При одобрении, изменении или удалении комментария сбрасывается кеш его статьи. При изменении или удалении самой статьи очищается весь кеш. [Кеш статьи (line 92)](app/Http/Controllers/ArticleController.php#L92) · [Сброс при одобрении (line 26)](app/Http/Controllers/CommentModerationController.php#L26)

Перед запуском сидера укажите свои MODERATOR_EMAIL и MODERATOR_PASSWORD в .env.
