<?php

namespace App\Console;


use Illuminate\Console\Scheduling\Schedule;
use App\Schedules\AggregateSensorSchedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {

        // ✅ NEW: Add your sensor aggregation schedule
        $schedule->call(AggregateSensorSchedule::class)->everyMinutes();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
