<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class DailyStatisticsMail extends Mailable
{
    public function __construct(public string $day, public int $views, public int $comments)
    {
    }

    public function build(): self
    {
        return $this->subject("Статистика сайта за {$this->day}")->view('mail.daily-statistics');
    }
}
