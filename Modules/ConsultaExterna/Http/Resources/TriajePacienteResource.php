<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TriajePacienteResource extends JsonResource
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
            'IdPaciente' => $this->IdPaciente,
            'ApellidosNombres' => $this->ApellidosNombres,
            'NroDocumento' => $this->NroDocumento,
            'NroHistoria' => $this->NroHistoriaClinica,
            'DocIdentidad' => $this->DocIdentidad->Descripcion,
            'CodigoSIS' => $this->DocIdentidad->CodigoSIS,
            'Sexo' => $this->Sexo->Descripcion,
            'IdTipoSexo' => $this->IdTipoSexo,
            'EsGestante'=> $this->EsGestante,
            'IdCondicionMaterna'=> $this->IdCondicionMaterna,
            'CondicionMaterna' => $this->condicionMaterna->Descripcion ?? null,
            'Foto' => $this->Imagen,
        ];
    }
}
