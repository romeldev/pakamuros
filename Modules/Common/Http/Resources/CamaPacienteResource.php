<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CamaPacienteResource extends JsonResource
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
            'NumeroArchivo' => $this->NumeroArchivo,
            'NumeroHistoria' => $this->NumeroHistoria,
            'IdTipoSexo' => $this->IdTipoSexo,
            'Sexo' => $this->sexo->Descripcion,
            'Edad' => $this->EdadEscalaTexto,
            'ApellidosNombres' => $this->ApellidosNombres,
        ];
    }
}
