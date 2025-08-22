<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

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
        \App\Console\Commands\GenerarCorteCamasCommand::class,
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
        // Ejecutar el verificador de tareas programadas cada minuto
        $schedule->command('camas:generar-corte')->everyMinute();
        // $schedule->command('sis:consultar-paquetes')->everyMinute();
        $schedule->command('sis:consultar-paquetes')->everyTwoMinutes();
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
