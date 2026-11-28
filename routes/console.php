<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Hostinger Single-Cron Scheduler
|--------------------------------------------------------------------------
| Configure ONE cron job in Hostinger hPanel:
| * * * * * php /home/uXXXX/domains/yourdomain.com/artisan schedule:run >> /dev/null 2>&1
*/

Schedule::command('queue:work --stop-when-empty --tries=3 --max-time=50')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('events:send-reminders')
    ->everyFifteenMinutes()
    ->withoutOverlapping();

Schedule::command('trial:purge-expired')
    ->hourly()
    ->withoutOverlapping();
