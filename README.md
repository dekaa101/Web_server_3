В ЛР10 после создания новости Laravel сохраняет задание VeryLongJob в таблицу jobs. Сайт сразу открывает сохранённую новость, а отправку письма выполняет отдельный процесс — воркер очереди. Воркер забирает задание, отправляет письмо модератору через SMTP и после успеха удаляет задание из очереди.
1. .env — QUEUE_CONNECTION=database указывает Laravel хранить задания очереди в базе данных. [Открыть файл (line 17)](.env.example#L17)
2. Миграция 08_queue.php — создаёт jobs для заданий очереди и failed_jobs для заданий, которые провалились после всех попыток. [Открыть файл](database/migrations/08_queue.php)
3. ArticleController.php → store() — сохраняет статью и через Bus::dispatch(new VeryLongJob($article)) ставит отправку письма в очередь. [Открыть файл (line 53)](app/Http/Controllers/ArticleController.php#L53)
4. VeryLongJob.php → handle() — отправляет модератору письмо NewArticleMail. Класс письма и его Blade-шаблон переиспользуются из ЛР8. [Открыть файл (line 25)](app/Jobs/VeryLongJob.php#L25)
Для демонстрации запусти в отдельном терминале из папки lab10 команду php artisan queue:work database, затем создай новость на сайте.

Перед запуском сидера укажите свои MODERATOR_EMAIL и MODERATOR_PASSWORD в .env.
