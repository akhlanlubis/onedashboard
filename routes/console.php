<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('wla:generate-daily')
    // ->dailyAt('00:01')
    ->everyMinute()
    ->withoutOverlapping()
    // ->onOneServer()
    ->sendOutputTo(storage_path('logs/daily-tasks.log'));

Schedule::command('wla:generate')
    ->everyMinute()
    // ->dailyAt('00:01')
    ->withoutOverlapping()
    // ->onOneServer()
    ->appendOutputTo(storage_path('logs/daily-tasks.log'));

// php artisan schedule:list -> melihat daftar commend