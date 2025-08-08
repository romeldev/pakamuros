<?php

namespace Modules\Repo\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RepoServicioResource extends JsonResource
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
            'IdServicio' => $this->IdServicio,
            'IdDepartamento' => $this->IdDepartamento,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdEspecialidad' => $this->IdEspecialidad,
            'Nombre' => $this->Nombre,
            'Triaje' => $this->Triaje,
            'EsTriaje' => $this->EsTriaje,
            'TopicoAmbulatorio' => $this->TopicoAmbulatorio,
            'EsObservacionEmergencia' => $this->EsObservacionEmergencia,
            'FuaCodigoPrestacion' => $this->CodigoPrestacional? $this->CodigoPrestacional->FuaCodigoPrestacion: null,
            'EsObservacionEmergencia' => $this->EsObservacionEmergencia,
            'TipoEmergencia' => $this->TipoEmergencia,
            'RegistraCondicionMaterna' => $this->RegistraCondicionMaterna,
            'UsaModuloMaterno' => $this->UsaModuloMaterno,
            'GeneraFuaEnBuzon' => $this->GeneraFuaEnBuzon,
            'GeneraFuaEnCita' => $this->GeneraFuaEnCita,
            'IdDepartamento' => $this->Especialidad? $this->Especialidad->IdDepartamento: null,
            'EsImagenologia' => $this->EsImagenologia,
        ];
    }
}
