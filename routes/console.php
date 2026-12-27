<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('orders:daily-statistics')
    ->dailyAt('23:59')
    ->timezone(config('app.timezone'))
    ->appendOutputTo(storage_path('logs/daily-order-statistics.log'));
