<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes / Scheduled Tasks
|--------------------------------------------------------------------------
| Auto-generate simulated IoT readings every 5 minutes for ALL active
| greenhouses belonging to any user (admin or farmer).
*/

Schedule::command('iot:generate --all')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->runInBackground();
