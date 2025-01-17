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
            'CodigoDocumento' => $this->CodigoDocumento,
            'NroDocumento' => $this->NroDocumento,
            'NroHistoria' => $this->NroHistoria,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'Nombres' => $this->Nombres,
            'CodigoSexo' => $this->CodigoSexo,
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d'): null,
            'Direccion' => $this->Direccion,
            'UbigeoActual' => $this->UbigeoActual,
            'UbigeoReniec' => $this->UbigeoReniec,
            'Celular' => $this->Celular,

            'UbigeoActualDescripcion' => $this->DistritoActual->Descripcion,
            'UbigeoReniecDescripcion' => $this->DistritoReniec->Descripcion,
        ];
    }
}
