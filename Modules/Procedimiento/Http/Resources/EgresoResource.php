<?php

namespace Modules\Procedimiento\Http\Resources;

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Resources\Json\JsonResource;

class EgresoResource extends JsonResource
{

    public function toArray($request)
    {   

        return [
            'TieneEgreso' => $this->TieneEgreso,
            'FechaHoraEgreso' => $this->FechaEgreso ? $this->FechaEgreso->format('Y-m-d H:i') : null,
            'IdDestinoAtencion' => $this->EsConsultaExterna ? $this->AtencionProcedimiento->IdDestinoAtencion : null,

            /*'IdTipoReferencia' => $this->DatosAdicionales->IdTipoReferenciaDestino,
            'IdEstablecimiento' => $this->DatosAdicionales->IdTipoReferenciaDestino == TipoReferencia::MINSA
                ? $this->DatosAdicionales->IdEstablecimientoDestino
                : $this->DatosAdicionales->IdEstablecimientoNoMinsaDestino,
            'NroReferencia' => $this->DatosAdicionales->NroReferenciaDestino,*/
            'ProximaCita'=> $this->EsConsultaExterna ? $this->AtencionProcedimiento->DatosAdicionales->ProximaCita : null,

            'Observaciones' => $this->EsConsultaExterna ? $this->AtencionProcedimiento->AtencionCe->CitaObservaciones : null,

            'DestinoAtencionCodigo' => $this->EsConsultaExterna ? $this->AtencionProcedimiento->DestinoAtencion->Codigo : null,

            'IdCondicionAlta' => $this->EsConsultaExterna ? $this->AtencionProcedimiento->IdCondicionAlta : null,
            'Recomendaciones' => $this->Recomendaciones,
            'Complicacion' => $this->Complicacion,
            'ComplicacionText' => $this->ComplicacionText,
            'Condicion' => $this->Condicion,
            'OtraCondicion' => $this->OtraCondicion,
        ];
    }
}
