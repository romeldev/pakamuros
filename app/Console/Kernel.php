<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Artisan;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \Modules\SISPRO\Console\ConsultarPaquetes::class,
        \Modules\SISPRO\Console\UpdateMedicamentos::class,
        \Modules\SISPRO\Console\UpdateInsumos::class,
        \Modules\SISPRO\Console\TCPServer::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        //    $schedule->call('App\Http\Controllers\Oxigeno\PrescripcionController@calcConsumoDiario')->cron('0 8 * * *');

        // $schedule->command('sis:consultar-paquetes')->everyMinute();
        // $schedule->command('sis:consultar-paquetes')->everyTwoMinutes();

        \Log::info('Ejecutando schedule ' . now()->toDateTimeString());

        $schedule->call(function () {
            Artisan::call('susalud:registrar-acreditaciones');
            Artisan::call('susalud:autorizar-acreditaciones');
        })
        ->daily('00:00')
        ->name('registrar-autoriza-acreditaciones')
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
