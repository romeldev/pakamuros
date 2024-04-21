<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuscarResponsableResource extends JsonResource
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
            'IdTipoDocumento' => $this->idTipoDocumento,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'IdTipoSexo' => $this->IdTipoSexo,
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d') : null,

            'IdProfesion' => $this->Medico->Especialidad->IdEspecialidadRefcon,
            'IdColegio' => $this->Medico->Colegio->IdColegio,
            'DescColegio' => $this->Medico->Colegio->Descripcion,
            'Profesion' => $this->Medico->Especialidad,
        ];
    }
}
