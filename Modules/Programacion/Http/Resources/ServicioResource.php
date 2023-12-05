<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServicioResource extends JsonResource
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
            'IdEspecialidad'=> $this->IdEspecialidad,
            'Nombre'=> $this->Nombre,
            'IdDepartamento'=> $this->IdDepartamento,
            'IdTipoServicio'=> $this->IdTipoServicio,
            'IdServicioCatalogo'=> $this->IdServicioCatalogo,
            'IdUps'=>  $this->IdUps,
            'TiempoPromedioAtencion'=>  $this->TiempoPromedioAtencion,
            'MedicoNoMedico'=>  $this->MedicoNoMedico,
            //relaciones
            'NombreTipoServicio'=> $this->TipoServicio->Descripcion,   
            'NombreServicio'=> $this->ServicioCatalogo->Denominacion,
            'NombreUps'=> $this->UpsDepartamentoHospital->Ups->Denominacion,

        ];
    }
}
