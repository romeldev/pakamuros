<?php

namespace App\Console\Commands;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Parametro;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CerrarCuentaCECommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cerrar-cuenta-ce';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cerrar cuentas de paciente de ce que pasen el tiempo especificado en el parametro TIEMPO_CIERRE (default 30 dias)';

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
            $cuentas = [];
            $tiempo = Parametro::where('Tipo', 'CE_ATENCION')
                ->where('Codigo', 'TIEMPO_CIERRE')
                ->first()->ValorTexto ?? 30;
            $lote_size = 1000;
            ini_set('memory_limit', '-1');
            $records = CuentaAtencion::join('Atenciones', 'Atenciones.IdCuentaAtencion', '=', 'FacturacionCuentasAtencion.IdCuentaAtencion')
                ->where('IdEstado', 1)
                ->where('IdTipoServicio', 1)
                ->where('idFuenteFinanciamiento', 3)
                ->whereDate('FechaIngreso', '<=', Carbon::now()->subDays($tiempo)->format('Y-m-d'))
                ->orderBy('Atenciones.IdCuentaAtencion', 'desc')
                ->get();

            $cuentasIds = $records->pluck('IdCuentaAtencion')->toArray();
            $cuentasIdsPorLote = array_chunk($cuentasIds, $lote_size);

            foreach ($cuentasIdsPorLote as $cuentasIds) {
                CuentaAtencion::whereIn('IdCuentaAtencion', $cuentasIds)
                    ->update(['IdEstado' => 4]);
                Atencion::whereIn('IdCuentaAtencion', $cuentasIds)
                    ->update(['idEstadoAtencion' => 2]);
                array_push($cuentas, ...$cuentasIds);
            }

            // foreach ($records as $record) {
            //     $record->IdEstado = 4;
            //     $record->save();
            //     $record->atencion->idEstadoAtencion = 3;
            //     $record->atencion->save();
            //     $cuentas[] = $record->IdCuentaAtencion;
            // }
            if (count($cuentas) == 0) {
                $this->info('No se encontraron cuentas para cerrar');
            }else{
                $this->info('Cuentas cerradas: ' . implode(', ', $cuentas));
            }
        } catch (\Throwable $th) {
            $this->error($th->getMessage());
        }
    }
}
