<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuaResumenShowResource extends JsonResource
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
            'IdResumen' => $this->IdResumen,
            'Anio' => $this->Anio,
            'Mes' => $this->Mes,
            'NroEnvio' => $this->NroEnvio,
            'NombrePaquete' => $this->NombrePaquete,
            'VersionTrama' => $this->VersionTrama,
            'CantATE' => $this->CantATE,
            'CantSMI' => $this->CantSMI,
            'CantDIA' => $this->CantDIA,
            'CantMED' => $this->CantMED,
            'CantINS' => $this->CantINS,
            'CantPRO' => $this->CantPRO,
            'CantSER' => $this->CantSER,
            'CantNRN' => $this->CantNRN,
            'NombreApp' => $this->NombreApp,
            'VersionApp' => $this->VersionApp,
            'VersionEnvio' => $this->VersionEnvio,
            'IdTipoDocEmisor' => $this->IdTipoDocEmisor,
            'NroDocEmisor' => $this->NroDocEmisor,

            'Paquete' => [
                'IdResumen' => $this->Paquete->IdResumen,
                'Codigo' => $this->Paquete->Codigo,
                'Nombre' => $this->Paquete->Nombre,
                'Respuesta' => $this->Paquete->Respuesta,
                'PaqueteId' => $this->Paquete->PaqueteId,
                'Estado' => $this->Paquete->Estado,
                'EstadoColor' => $this->Paquete->EstadoColor,

                'PasoId' => $this->Paquete->PasoId,
                'PasoDescripcion' => $this->Paquete->PasoDescripcion,
                'PasoEstado' => $this->Paquete->PasoEstado,
                'AteCargadas' => $this->Paquete->AteCargadas,
                'AteDuplicadas' => $this->Paquete->AteDuplicadas,
                'AteConsolidadas' => $this->Paquete->AteConsolidadas,
                'AteObservadas' => $this->Paquete->AteObservadas,
                'AteProduccion' => $this->Paquete->AteProduccion,
                'Observaciones' => $this->Paquete->Observaciones,
                // 'Sefamoro' => $this->Paquete->Semaforo,
                'FechaConsulta' => $this->Paquete->FechaConsulta,
            ]
        ];
    }
}
