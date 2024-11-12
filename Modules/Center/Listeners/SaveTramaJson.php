<?php

namespace Modules\Center\Listeners;

use Modules\Center\Events\AtencionFinalizada;
use Modules\Center\Models\TramaJson;
use Modules\Center\Services\TramaJsonBuilder;

class SaveTramaJson
{
    public function handle(AtencionFinalizada $event)
    {
        $IdAtencion = $event->atencion->IdAtencion;

        $ReqData = (new TramaJsonBuilder($IdAtencion))->generate();

        $trama = TramaJson::find($IdAtencion);

        if($trama===null) {
            $trama = new TramaJson();
            $trama->IdAtencion = $IdAtencion;
            $trama->IdEstado = TramaJson::ESTADO_REGISTRADO;
            $trama->ReqData = $ReqData;
            $trama->save();
        }else {
            $trama->IdEstado = TramaJson::ESTADO_REGISTRADO;
            $trama->ReqData = $ReqData;
            $trama->ResData = null;
            $trama->FechaEnvio = null;
            $trama->ResCodigo = null;
            $trama->ResData = null;
            $trama->save();
        }
    }
}
