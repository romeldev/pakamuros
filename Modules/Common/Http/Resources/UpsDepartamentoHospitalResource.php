<?php
// common
namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UpsDepartamentoHospitalResource extends JsonResource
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
            'IdUpsDepartamentosHospital'=> $this->IdUpsDepartamentosHospital,
            'IdUps'=> $this->IdUps,
            'IdDepartamentosHospital'=> $this->IdDepartamentosHospital,
            'Estado'=>$this->Estado,
            //relaciones
            'NombreUps'=> $this->Ups->Denominacion, 
            'CodigoUps'=> $this->Ups->CodigoSuSalud, 
            'NombreDepartamento'=> $this->DepartamentoHospital->Nombre,
        ];
    }
}
