<?php

namespace Modules\Susalud\Console;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Susalud\Models\Catalogo\Iafas;
use Modules\Susalud\Services\AcreditacionService;

class RegistraAcreditaciones extends Command
{
    protected $signature =  'susalud:registra-acreditaciones
                        {--fecha= : Fecha de atencion (YYYY-MM-DD)}';

    protected $description = 'susalud:registra-acreditaciones';

    protected AcreditacionService $acreditacionService;

    public function __construct(AcreditacionService $acreditacionService)
    {
        parent::__construct();
        $this->acreditacionService = $acreditacionService;
    }

    public function handle()
    {
        // php artisan susalud:registra-acreditaciones --fecha=2025-07-25

        $fechaAtencion = $this->option('fecha');

        if($fechaAtencion) {
            $fechaAtencion = Carbon::createFromFormat('Y-m-d', $fechaAtencion);
        } else {
            $fechaAtencion = Carbon::now();
        }

        // Aseguradoras con convenios
        $aseguradoras = Iafas::where('HAY_CONVENIO', true)->get();
        $codigosIafas = $aseguradoras->pluck('CO_IAFASCODE')->toArray();

        $atenciones = Atencion::query()
            ->whereHas('TipoFinanciamiento', function ($query) use ($codigosIafas) {
                $query->whereIn('CodigoIafas', $codigosIafas);
            })
            ->where('IdEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->whereDate('FechaIngreso', '=', $fechaAtencion)
            ->whereNotNull('FechaIngreso')
            ->get();
        
        // dd($fechaAtencion, $atenciones->count());

        $count = 0;
        foreach ($atenciones as $atencion) {
            try {
                $acreditacion = $this->acreditacionService->registerFromAtencion($atencion->IdAtencion, 4792);
                if($acreditacion) {
                    $count++;
                }
            } catch (\Exception $e) {
                $this->error("Error al registrar acreditación para la atención ID: {$atencion->IdAtencion}. Mensaje: {$e->getMessage()}");
            }
        }

        $this->info("Total de acreditaciones registradas: {$count}");
    }
}
