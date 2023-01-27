<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SelectEspecialidadMedicosResource extends JsonResource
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
            'value' => $this->IdEspecialidad,
            'text' => $this->Nombre,
            'medicos' => $this->medicos->map(function($medico){
                return [
                    'value' => $medico->IdMedico,
                    'text' => $medico->empleado->ApellidosNombres,
                    'IdEmpleado' => $medico->IdEmpleado,
                ];
            }),
        ];
    }
}
