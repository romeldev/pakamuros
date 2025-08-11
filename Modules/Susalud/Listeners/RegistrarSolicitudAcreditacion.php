<?php

namespace Modules\Susalud\Listeners;

use App\Events\AdmisionRegistrada;
use Carbon\Carbon;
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
        $acreditacionSolicitada = $this->acreditacionService->registerFromAtencion(
            $event->idAtencion
        );

        if($acreditacionSolicitada) {
            AutorizarAcreditacionJob::dispatch($acreditacionSolicitada->ID, true);
        }
    }
}
