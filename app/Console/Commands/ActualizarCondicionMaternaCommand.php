<?php

namespace App\Console\Commands;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ActualizarCondicionMaternaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:actualizar-condicion-materna';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualizar la condición materna de las pacientes';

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
        try {
            $temps = [];
            $records = Paciente::where('IdCondicionMaterna', 1)->get();

            foreach ($records as $value) {
                $fechaParto = $value->FechaUltimaMenstruacion;
                $fechaParto->addDays(7);
                $fechaParto->subMonths(3);
                $fechaParto->addYears(1);
                // dd($fechaParto->isFuture(), $fechaParto->format('Y-m-d H:i:s'));
                if (!$fechaParto->isFuture()) {
                    $value->IdCondicionMaterna = 0;
                    $value->EdadGestacionalSemanas = null;
                    $value->EdadGestacionalDias = null;
                    $value->FechaUltimaMenstruacion = null;
                    $value->EsGestante = false;
                    $value->save();
                    $temps[] = $value->IdPaciente;
                }
            }
            if (count($temps) == 0) {
                $this->info('No se encontraron cuentas para cerrar');
            }else{
                $this->info('Se actualizaron las siguientes pacientes: '.implode(', ', $temps));
            }
        } catch (\Throwable $th) {
            $this->error($th->getMessage());
        }
    }
}
