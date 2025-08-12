<?php

namespace Modules\Susalud\Listeners;

use App\Events\AdmisionRegistrada;
use App\SIGH\Models\Common\Atencion;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\Susalud\Jobs\AutorizarAcreditacionJob;
use Modules\Susalud\Services\AcreditacionService;

class RegistrarSolicitudAcreditacion
{
    protected AcreditacionService $acreditacionService;

    public function __construct(AcreditacionService $acreditacionService)
    {
        $this->acreditacionService = $acreditacionService;
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(AdmisionRegistrada $event)
    {
        $atencion = Atencion::find($event->idAtencion);
        $fechaAtencion = $atencion->FechaIngreso;
        $now = Carbon::now();

        if($fechaAtencion->isSameDay($now)) {
            $acreditacionSolicitada = $this->acreditacionService->registerFromAtencion(
                $event->idAtencion
            );
    
            if($acreditacionSolicitada) {
                AutorizarAcreditacionJob::dispatch($acreditacionSolicitada->ID, true);
            }
        }else {
            // Log::info("La atención con ID {$event->idAtencion} no es del día de hoy.");
        }

    }
}
