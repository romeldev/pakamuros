<?php

namespace Modules\Susalud\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuscarPacienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'idPaciente'  => $this->IdPaciente,
            'idDocumento'  => $this->IdDocIdentidad,
            'nroDocumento'  => $this->NroDocumento,
            'idSexo'  => $this->IdTipoSexo,
            'apellidosNombres'  => $this->ApellidosNombres,

            'documento' => $this->DocIdentidad->Descripcion,
            'sexo' => $this->Sexo->Descripcion,
            'nacimiento' => $this->FechaNacimiento->format('Y-m-d'),
        ];
    }
}
