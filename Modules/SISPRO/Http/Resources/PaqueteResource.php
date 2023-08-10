<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaqueteResource extends JsonResource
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
            'IdPaquete' => $this->IdPaquete,
            'Periodo' => $this->Periodo,
            'FechaEnvio' => $this->Periodo,
            'CantATE' => $this->Resumen->CantATE,

            'EstadoEnvio' => $this->EstadoEnvio,

            'Nombre' => $this->Nombre,
            'Respuesta' => $this->Respuesta,
            'PaqueteId' => $this->PaqueteId,
            'IdEstado' => $this->IdEstado,
            'PasoId' => $this->PasoId,
            'PasoDescripcion' => $this->PasoDescripcion,
            'PasoEstado' => $this->PasoEstado,
            'AteCargadas' => $this->AteCargadas,
            'AteDuplicadas' => $this->AteDuplicadas,
            'AteConsolidadas' => $this->AteConsolidadas,
            'AteObservadas' => $this->AteObservadas,
            'AteProduccion' => $this->AteProduccion,
            'Observaciones' => $this->Observaciones,
            'FechaEnvio' => $this->FechaEnvio,
            'FechaConsulta' => $this->FechaConsulta,
        ];
    }
}
