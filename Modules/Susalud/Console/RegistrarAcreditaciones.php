<?php

namespace Modules\Susalud\Console;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Susalud\Models\Catalogo\Iafas;
use Modules\Susalud\Services\AcreditacionService;

class RegistrarAcreditaciones extends Command
{
    protected $signature =  'susalud:registrar-acreditaciones';

    protected $description = 'susalud:registra-acreditaciones';

    protected AcreditacionService $acreditacionService;

    public function __construct(AcreditacionService $acreditacionService)
    {
        parent::__construct();
        $this->acreditacionService = $acreditacionService;
    }

    public function handle()
    {
        $fechaAtencion = Carbon::now();
        $this->info("Iniciando registro de acreditaciones para el dia de hoy {$fechaAtencion->toDateString()}");
        // dd($fechaAtencion->toDateString());

        // Aseguradoras con convenios
        $aseguradoras = Iafas::where('HAY_CONVENIO', true)->get();
        $codigosIafas = $aseguradoras->pluck('CO_IAFASCODE')->toArray();

        $atenciones = Atencion::query()
            ->whereHas('TipoFinanciamiento', function ($query) use ($codigosIafas) {
                $query->whereIn('CodigoIafas', $codigosIafas);
            })
            // ->where('IdFormaPago', 2) // solo sis
            ->where('IdEstadoAtencion', EstadoAtencion::REGISTRADO)

            // ->whereYear('FechaIngreso', '>=', 2025)
            ->whereDate('FechaIngreso', '<=', $fechaAtencion)
            ->whereNull('FechaEgreso')
            ->whereIn('IdTipoServicio', [
                TipoServicio::CONSULTA_EXTERNA,
                TipoServicio::EMERGENCIA,
                TipoServicio::HOSPITALIZACION
            ])
            ->get();
        // dd($fechaAtencion->toDateString(), $codigosIafas, $atenciones->count());

        $acreditacionIds = [];

        foreach ($atenciones as $atencion) {
            $tipo = $atencion->IdTipoServicio == 1 ? 'CEXT' : ($atencion->IdTipoServicio == 2 ? 'EMER' : ($atencion->IdTipoServicio == 3 ? 'HOSP' : 'OTRO'));
            $id = $atencion->IdAtencion;
            $fechaIngreso = $atencion->FechaIngreso->toDateString();
            $acreditacion = null;
            // la consulta externa solo se registra si es el dia de la atencion
            if ($atencion->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA ) {
                if ($fechaAtencion->isSameDay($atencion->FechaIngreso)) {
                    $acreditacion = $this->acreditacionService->registerFromAtencion($atencion->IdAtencion, null);
                    if($acreditacion) $acreditacionIds[] = $acreditacion->ID;
                    // $this->line("✅ {$tipo} Atención ID: {$id} fecha de ingreso: {$fechaIngreso}");
                }else {
                    // $this->line("❌ {$tipo} Atención ID: {$id} fecha de ingreso: {$fechaIngreso} no se registra porque no es el dia de la atencion");
                }
            } else {
                $acreditacion = $this->acreditacionService->registerFromAtencion($atencion->IdAtencion, $fechaAtencion);
                if($acreditacion) $acreditacionIds[] = $acreditacion->ID;
                // $this->line("✅ {$tipo} Atención ID: {$id} fecha de ingreso: {$fechaIngreso}");
            }
        }

        $totalAcreditaciones = count(array_unique($acreditacionIds));

        $this->info("{$totalAcreditaciones} acreditaciones registradas a partir de  {$atenciones->count()} atenciones.");
    }
}
