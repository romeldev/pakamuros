<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaqueteShowResource extends JsonResource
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
            'Estado' => $this->Estado,
            'Periodo' => $this->Periodo,
            'AnioMes' => $this->AnioMes,
            'CantATE' => $this->Resumen->CantATE,

            'Nombre' => $this->Nombre,
            'Respuesta' => $this->Respuesta,

            'PasoDescripcion' => $this->PasoDescripcion,
            'AteCargadas' => $this->AteCargadas,
            'AteDuplicadas' => $this->AteDuplicadas,
            'AteConsolidadas' => $this->AteConsolidadas,
            'AteObservadas' => $this->AteObservadas,
            'AteProduccion' => $this->AteProduccion,

            'Observaciones' => $this->Observaciones,

            'FechaRegistro' => $this->FechaRegistro,
            'FechaEnvio' => $this->FechaEnvio,
            'FechaConsulta' => $this->FechaConsulta,

            'RespuestaEnvio' => $this->RespuestaEnvio,
            'RespuestaConsulta' => $this->RespuestaConsulta,

            'Fuas' => PaqueteFuaResource::collection($this->Fuas),
            'Nota' => $this->Nota,
        ];
    }
}
