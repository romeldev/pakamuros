<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ResponsableReferenciaResource extends JsonResource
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
            'IdEmpleado' => $this->IdEmpleado,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'DescColegio' => $this->DescColegio,
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d') : null,
            'IdColegio' => $this->IdColegio,
            'IdProfesion' => $this->IdProfesion,
            'IdTipoSexo' => $this->IdTipoSexo,
            'IdTipoDocumento' => $this->IdTipoDocumento,
            'Nombres' => $this->Nombres,
            'NroDocumento' => $this->NroDocumento,
        ];
    }
}
