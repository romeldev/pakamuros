<?php

namespace Modules\Common\Http\Resources\Search;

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
          //  'IdCirujanoProfesional' => $this->IdCirujanoProfesional,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
              'ApellidosNombres' => trim("{$this->ApellidoPaterno} {$this->ApellidoMaterno}, {$this->Nombres}"),
           
        ];
    }
}
