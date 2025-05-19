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
        //$profesion = $this->Medico->Especialidad->ProfesionRefcon;

        return [
            'IdEmpleado' => $this->IdEmpleado,
            'CodigoDocumento' => (string) $this->idTipoDocumento,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'CodigoSexo' => $this->IdTipoSexo==1? 'M': ($this->IdTipoSexo==2? 'F': null),
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d') : null,
            'CodigoProfesion' => $this->Medico->Empleado->TipoEmpleado->ProfesionRefcon->Codigo, //$profesion->Codigo,
            'CodigoColegio' => $this->Medico->Empleado->TipoEmpleado->ProfesionRefcon->CodigoColegio, //$profesion->CodigoColegio,
        ];
    }
}
