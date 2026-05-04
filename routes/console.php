<?php

use App\Jobs\Dashboard\DailyActivityJob;
use App\Jobs\Dashboard\WeeklyReportJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Dispatch the daily activity job once per day (Cairo timezone)
Schedule::job(new DailyActivityJob)->daily()->at('00:05')->timezone('Africa/Cairo');

// Dispatch the weekly report job every Friday at midnight (Cairo timezone)
Schedule::job(new WeeklyReportJob)->fridays()->at('00:00')->timezone('Africa/Cairo');
