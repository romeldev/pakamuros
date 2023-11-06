<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TurnoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        //return parent::toArray($request);
        return [
            'IdTurno'=> $this->IdTurno,
            'Codigo'=> $this->Codigo,
            'Descripcion'=> $this->Descripcion,
            'HoraInicio'=>  $this->HoraInicio,
            'HoraFin'=>  $this->HoraFin,
            'IdTipoServicio'=>  $this->IdTipoServicio,
            'IdEspecialidad'=>  $this->IdEspecialidad,
            'IdTipoTurnoRef'=>  $this->IdTipoTurnoRef,
            'Pakamuros'=> $this->Pakamuros,
            //relaciones
            'NombreServicio'=> $this->TipoServicio->Descripcion,   
           // 'TipoTurno'=> $this->TipoTurno->Turno,        

        ];
    }
}
