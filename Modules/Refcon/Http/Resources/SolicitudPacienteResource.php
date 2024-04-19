<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudPacienteResource extends JsonResource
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
            'IdTipoDocumento' => $this->IdTipoDocumento,
            'NroDocumento' => $this->NroDocumento,
            'NroHistoria' => $this->NroHistoria,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'Nombres' => $this->Nombres,
            'IdTipoSexo' => $this->IdTipoSexo,
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d') : null,
            'Direccion' => $this->Direccion,
            'IdDistritoActual' => $this->IdDistritoActual,
            'IdDistritoReniec' => $this->IdDistritoReniec,
            'Celular' => $this->Celular,

            // 'IdSiaSis' => $this->IdSiaSis,
            // 'IdFinanciador' => $this->IdFinanciador,
            // 'IdTipoSeguro' => $this->IdTipoSeguro,
            // 'NroSeguro' => $this->NroSeguro,
            // 'FechaVenceSeguro' => $this->FechaVenceSeguro? $this->FechaVenceSeguro->format('Y-m-d') : null,

            'DescDistritoActual' => $this->DistritoActual->Descripcion,
            'DescDistritoReniec' => $this->DistritoReniec->Descripcion,
        ];
    }
}
