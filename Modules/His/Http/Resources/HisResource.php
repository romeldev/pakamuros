<?php

namespace Modules\His\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class HisResource extends JsonResource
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
            'Id'                => $this->Id,
            'IdAtencion'        => $this->IdAtencion,
            'Paciente'          => $this->ApellidosNombres,
            'NroDocumento'      => $this->NroDocumento,
            'Edad'              => $this->Edad,
            'FechaIngreso'      => Carbon::parse($this->FechaIngreso->format('Y-m-d') . ' ' . $this->HoraIngreso),
            'FechaCrea'         => $this->FechaCrea,
            'UsuarioCrea'       => $this->UsuarioCrea->ApellidosNombres,
            'Atiende'           => $this->Medico->Empleado->ApellidosNombres,
            'Cuenta'            => $this->Atencion->Cuenta->IdCuentaAtencion,
            'Servicio'          => $this->Servicio->Nombre,
            'Estado'            => $this->Estado,
            'IdCitaMinsa'       => $this->IdCitaMinsa,
            'Doc'               => DocResource::make($this->Atencion->Cita->Programacion->DocHojaHis),
        ];
    }
}
