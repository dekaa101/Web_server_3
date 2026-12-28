В ЛР9 читатель оставляет комментарий, и сайт сообщает, что он ожидает модерации. Модератор открывает отдельную страницу и может принять или отклонить комментарий. После принятия комментарий появляется под новостью, а после отклонения удаляется.
1. Миграция 07_approval.php — добавляет в таблицу comments поле is_approved. У нового комментария оно равно false. (database/migrations/07_approval.php)
2. CommentController.php → store() — сохраняет комментарий и показывает сообщение «Комментарий ожидает модерации». [Открыть файл (line 15)](app/Http/Controllers/CommentController.php#L15)
3. routes/web.php и layouts/app.blade.php — can:moderator защищает маршруты модерации, а @can('moderator') показывает пункт меню только модератору. [Маршруты](routes/web.php) · [Меню](resources/views/layouts/app.blade.php)
4. CommentModerationController.php и moderation.blade.php — index() загружает ожидающие комментарии, шаблон показывает кнопки, approve() выставляет is_approved = true, а reject() удаляет комментарий. [Контроллер](app/Http/Controllers/CommentModerationController.php) · [Шаблон](resources/views/comments/moderation.blade.php)
5. ArticleController.php → show() — выбирает для страницы новости только комментарии с is_approved = true. [Открыть файл (line 71)](app/Http/Controllers/ArticleController.php#L71)

Перед запуском сидера укажите свои MODERATOR_EMAIL и MODERATOR_PASSWORD в .env.
