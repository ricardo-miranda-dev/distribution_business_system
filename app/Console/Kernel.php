<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Artisan;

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
        // $schedule->command('inspire')->hourly();

        // NUEVO: procesa la cola cada minuto
        // $schedule->command('queue:work --stop-when-empty --max-time=55')
        //     ->everyMinute()
        //     ->withoutOverlapping()
        //     ->runInBackground();

        // NUEVO: barrido de respaldo (por si el Job agoto reintentos)
        // $schedule->command('sri:consultar-pendientes')
        //     ->everyFiveMinutes()
        //     ->withoutOverlapping();

        //Nuevo Schedule
        $schedule->call(fn () => Artisan::call('queue:work', ['--stop-when-empty' => true, '--max-time' => 55]))
            ->name('procesar-cola')->everyMinute()->withoutOverlapping(2);

        $schedule->call(fn () => Artisan::call('sri:consultar-pendientes'))
            ->name('sri-consultar-pendientes')->everyTwoMinutes()->withoutOverlapping(3);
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
