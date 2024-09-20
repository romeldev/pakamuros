<?php

namespace Modules\Center\Listeners;

use Modules\Center\Events\AtencionFinalizada;
use Modules\Center\Models\ResumenAtencion;
use Modules\Center\Services\TramaBuilder;

class SaveResumenAtencion
{
    public function handle(AtencionFinalizada $event)
    {
        $resumenAtencion = ResumenAtencion::where('IdAtencion', $event->atencion->IdAtencion)->first();
        if($resumenAtencion===null) {
            $resumenAtencion = new ResumenAtencion();
            $resumenAtencion->IdAtencion = $event->atencion->IdAtencion;
            $resumenAtencion->Estado = ResumenAtencion::ESTADO_REGISTRADO;
            $resumenAtencion->Resumen = TramaBuilder::generate($event->atencion->IdAtencion);
            $resumenAtencion->save();
        }else {
            $resumenAtencion->Estado = ResumenAtencion::ESTADO_REGISTRADO;
            $resumenAtencion->Resumen = TramaBuilder::generate($event->atencion->IdAtencion);
            $resumenAtencion->FechaEnvio = null;
            $resumenAtencion->ResCodigo = null;
            $resumenAtencion->ResData = null;
            $resumenAtencion->save();
        }
    }
}
