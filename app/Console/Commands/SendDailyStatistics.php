<?php

namespace App\Console\Commands;

use App\Mail\DailyStatisticsMail;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SendDailyStatistics extends Command
{
    protected $signature = 'statistics:send-daily';

    protected $description = 'Отправить модераторам статистику за текущий день';

    public function handle(): int
    {
        $day = now(config('notifications.statistics_timezone'))->startOfDay();
        $start = $day->copy()->setTimezone(config('app.timezone'));
        $end = $day->copy()->addDay()->setTimezone(config('app.timezone'));
        $views = ArticleView::where('created_at', '>=', $start)->where('created_at', '<', $end)->count();
        $comments = Comment::where('created_at', '>=', $start)->where('created_at', '<', $end)->count();

        $failed = false;
        foreach (User::whereRelation('role', 'slug', Role::MODERATOR)->cursor() as $moderator) {
            try {
                Mail::to($moderator->email)->send(new DailyStatisticsMail($day->format('d.m.Y'), $views, $comments));
            } catch (TransportExceptionInterface $exception) {
                report($exception);
                $this->error("Не удалось отправить отчёт модератору #{$moderator->id}.");
                $failed = true;
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
