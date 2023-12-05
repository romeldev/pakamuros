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

        // dd($this->HoraInicio);
        //return parent::toArray($request);
        return [
            'IdTurno'=> $this->IdTurno,
            'Codigo'=> $this->Codigo,
            'Descripcion'=> $this->Descripcion,

           /* 'HoraInicio'=>  $this->HoraInicio->format('H:i'),
            'HoraFin'=>  $this->HoraFin->format('H:i'),*/
            'HoraInicio'=>  $this->HoraInicio,
            'HoraFin'=>  $this->HoraFin,

            'InicioBreak'=>  $this->InicioBreak !== null ? $this->InicioBreak->format('H:i') : null,
            'FinBreak'=> $this->FinBreak !== null ? $this->FinBreak->format('H:i') : null,
            'Estado'=> $this->Estado,
            'IdTipoServicio'=>  $this->IdTipoServicio,
            'IdTipoTurnoRef'=>$this->IdTipoTurnoRef,            
            'IdTipoHorario'=>  $this->IdTipoHorario,            
            //relaciones
            'NombreServicio'=> $this->TipoServicio->Descripcion,   
            //'TipoTurno'=> $this->TipoTurno->Turno,        

        ];
    }
}
