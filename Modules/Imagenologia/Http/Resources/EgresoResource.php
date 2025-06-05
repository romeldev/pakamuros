<?php

namespace Modules\Imagenologia\Http\Resources;

use App\SIGH\Models\Maestra\TipoReferencia;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\His\Http\Resources\DocResource;

class EgresoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'TieneEgreso' => $this->TieneEgreso,
            'FechaHoraEgreso' => $this->FechaHoraEgreso,
            'IdDestinoAtencion' => $this->IdDestinoAtencion,

            'IdTipoReferencia' => $this->DatosAdicionales->IdTipoReferenciaDestino,
            'IdEstablecimiento' => $this->DatosAdicionales->IdTipoReferenciaDestino == TipoReferencia::MINSA
                ? $this->DatosAdicionales->IdEstablecimientoDestino
                : $this->DatosAdicionales->IdEstablecimientoNoMinsaDestino,
            'NroReferencia' => $this->DatosAdicionales->NroReferenciaDestino,
            'ProximaCita'=>$this->DatosAdicionales->ProximaCita,

            'Observaciones' => $this->AtencionCe->CitaObservaciones,

            'DestinoAtencionCodigo' => $this->DestinoAtencion->Codigo,

            'IdCondicionAlta' => $this->IdCondicionAlta,
            'Recomendaciones' => $this->AtencionProcedimientoDatosAdicionales->Recomendaciones,
            // 'IdReferencia' => $this->Referencia->IdReferencia, //no existe en prod
        ];
    }
}
