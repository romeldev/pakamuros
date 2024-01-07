<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MedicoResource extends JsonResource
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
            'IdMedico'=> $this->IdMedico,
            'Colegiatura'=> $this->Colegiatura,
            'LoteHIS'=> $this->LoteHIS,
            'rne'=> $this->rne,
            'egresado'=> $this->egresado,
            'idColegioHIS'=> $this->idColegioHIS,
            'IdEmpleado'=> $this->IdEmpleado,
            //relaciones
            'DatoMedico'=> $this->Empleado->ApellidosNombres,  
            'Estado'=>$this->Empleado->esActivo, 
            'MedicoEspecialidad'=>$this->MedicoEspecialidad,  

        ];
    }
}
