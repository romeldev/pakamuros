<?php

namespace App\Console\Commands;

use App\Events\GenericEvent;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Console\Command;
use Symfony\Component\VarDumper\VarDumper;

class WatchPrinters extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'watch:printers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sondear conexiones activas de impresoras';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $seconds = config('printserver.polling')/1000;

        while (true) {
            try {
                $conexiones = Impresora::connections();
                $message = "Conexiones activas: " . count($conexiones);
                VarDumper::dump($message);

                GenericEvent::dispatch('auth', 'watch-printers', $conexiones);

                sleep($seconds); // Esperar 10 segundos antes del siguiente sondeo
            }catch (\Exception $e) {
                VarDumper::dump($e->getMessage());
            }
        }
    }
}
