<?php

namespace Modules\Common\Http\Resources;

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
        //dd($this->EspecialidadCE->IdEspecialidad);
        return [
            'IdServicio'=> $this->IdServicio,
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
            'NombreUps'=> $this->Ups->Denominacion,
            'NombreDepartamento'=> $this->DepartamentoHospital->Nombre,
            'EspecialidadCE' => EspecialidadCEResource::make($this->EspecialidadCE),
            'Estado' => $this->Estado,
            'Piso' => $this->Piso,

            'IdUpsHis' => $this->IdUpsHis,  //nuevo campo
        ];
    }
}
