<?php

namespace Modules\Center\Listeners;

use Modules\Center\Core\Fhir\BundleAtencion;
use Modules\Center\Events\AtencionFinalizada;
use Modules\Center\Models\TramaFhir;

class SaveTramaFhir
{
    public function handle(AtencionFinalizada $event)
    {
        $IdAtencion = $event->atencion->IdAtencion;

        $trama = TramaFhir::find($IdAtencion);

        $ReqData = BundleAtencion::build($IdAtencion);

        if($trama===null) {
            $trama = new TramaFhir();
            $trama->IdAtencion = $event->atencion->IdAtencion;
            $trama->Estado = TramaFhir::ESTADO_REGISTRADO;
            $trama->ReqData = $ReqData;
            $trama->save();
        }else {
            $trama->Estado = TramaFhir::ESTADO_REGISTRADO;
            $trama->ReqData = $ReqData;
            $trama->ResData = null;
            $trama->FechaEnvio = null;
            $trama->ResCodigo = null;
            $trama->ResData = null;
            $trama->save();
        }
    }
}
