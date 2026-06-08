<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\GenerateIoTReadings::class,
    ];

    /**
     * Scheduler — runs every 5 minutes to simulate IoT sensor data
     * In a real deployment, this would be replaced by actual sensor API calls.
     * For FYP purposes, this simulates continuous IoT data collection.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('iot:generate --all')
                 ->everyFiveMinutes()
                 ->withoutOverlapping()
                 ->runInBackground();
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
