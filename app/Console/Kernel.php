<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Send bill reminders daily at 8 AM
        $schedule->command('bills:send-reminders', ['--type' => 'reminder'])
            ->dailyAt('08:00')
            ->withoutOverlapping();

        // Send overdue reminders daily at 10 AM
        $schedule->command('bills:send-reminders', ['--type' => 'overdue'])
            ->dailyAt('10:00')
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
