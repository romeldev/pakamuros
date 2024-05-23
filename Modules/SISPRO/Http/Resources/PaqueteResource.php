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

            'FechaEnvio' => $this->FechaEnvio,
            'FechaConsulta' => $this->FechaConsulta,

            'RespuestaEnvio' => $this->RespuestaEnvio,
            'RespuestaConsulta' => $this->RespuestaConsulta,

            'FechaRegistro' => $this->FechaRegistro,

            // 'PaqueteId' => $this->PaqueteId,
            // 'PasoId' => $this->PasoId,
            // 'IdEstado' => $this->IdEstado,
            // 'Paso' => $this->Paso,
            // 'PasoEstado' => $this->PasoEstado,

            'Nota' => $this->Nota,
            'Trama' => $this->getTrama(),
        ];
    }

    public function getTrama() {
        if(request()->tramas && request()->tramas->count()){
            return request()->tramas->where('nombre', $this->Nombre)->first();
        }else {
            return null;
        }
    }
}
