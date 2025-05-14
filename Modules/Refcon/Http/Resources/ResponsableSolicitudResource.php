<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ResponsableSolicitudResource extends JsonResource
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
            'Tipo' => $this->Tipo,
            'IdEmpleado' => $this->IdEmpleado,
            'CodigoDocumento' => $this->CodigoDocumento,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'CodigoProfesion' => $this->CodigoProfesion,
            'CodigoColegio' => $this->CodigoColegio,
            'CodigoSexo' => $this->CodigoSexo,
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d'): null,
            'Celular' => $this->Celular,
        ];
    }
}
