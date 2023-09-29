<?php

namespace Modules\SISPRO\Console;

use Illuminate\Console\Command;
use Modules\SISPRO\Jobs\ConsultarPaquete;
use Modules\SISPRO\Models\Maestra\EstadoEnvio;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;
use Modules\SISPRO\Models\Paquete;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class ConsultarPaquetes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sis:consultar-paquetes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consulta al servicio SOAP del sis y actualiza el estado del paquete localmente.';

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
     * @return mixed
     */
    public function handle(){

        // Consultar estado del paquete solo si el estado de envio = 0 (DATOS_EXITOSOS) y  el estado del paquete = 1 (PROCESANDO)
        $paquetes = Paquete::query()
            ->where('IdEstadoEnvio', EstadoEnvio::DATOS_EXITOSOS)
            ->where(function($q) {
                $q->where('IdEstado', EstadoPaquete::PROCESANDO)
                    ->orWhere('IdEstado', EstadoPaquete::LOCAL);
            })
            ->get();


        foreach ($paquetes as $paquete) {
            ConsultarPaquete::dispatch($paquete->Nombre)->onQueue('ConsultarPaquete');
        }
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            // ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
