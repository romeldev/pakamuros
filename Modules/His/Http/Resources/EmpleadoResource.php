<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmpleadoResource extends JsonResource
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
            'Empleado'  => $this->ApellidosNombres,
            'NumeroDocumento' => $this->NroDocumento,
            'IdTipoDocumento' => $this->idTipoDocumento,
            'IdPais'            => $this->Pais->Codigo,
            'IdTipoDocumento' => $this->idTipoDocumento,
            'IdTipoDocumento' => $this->idTipoDocumento,

        ];
    }
}
