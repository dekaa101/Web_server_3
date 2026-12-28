Когда модератор создаёт статью, Laravel сохраняет уведомление в базе для каждого читателя. Читатель может увидеть его при следующем входе: в меню появятся название статьи и счётчик непрочитанных. Когда читатель нажимает на название, сайт отмечает уведомление прочитанным и открывает статью.
Какие файлы открыть на защите
1. Миграция 09_notifications.php — создаёт таблицу notifications. В ней хранится получатель, данные уведомления и поле read_at. Пока read_at пустое, уведомление считается непрочитанным. [Миграция](database/migrations/09_notifications.php)
2. NewArticleNotification.php — метод via() выбирает канал database, а toDatabase() указывает, что сохранить: ID и название статьи. [Класс уведомления](app/Notifications/NewArticleNotification.php)
3. ArticleController.php → store() — после сохранения статьи выбираем пользователей с ролью reader и вызываем Notification::send(). Laravel создаёт отдельную запись для каждого получателя. [Контроллер статей](app/Http/Controllers/ArticleController.php)
4. menu.blade.php — показывает вошедшему пользователю список его непрочитанных уведомлений и их количество. [Меню уведомлений](resources/views/notifications/menu.blade.php)
5. NotificationController.php → read() — ищет уведомление среди записей текущего пользователя, вызывает markAsRead() и перенаправляет на статью. Так читатель может отметить прочитанным только своё уведомление. [Контроллер уведомлений](app/Http/Controllers/NotificationController.php)

Перед запуском сидера укажите свои MODERATOR_EMAIL и MODERATOR_PASSWORD в .env.
