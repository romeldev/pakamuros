<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RepoCuentasRes extends JsonResource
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
            'Paciente'          => $this->paciente->FullName,
            'HC'                => $this->paciente->NroHistoriaClinica,
            'Cuenta'            => $this->IdCuentaAtencion,
            'IdAtencion'        => $this->IdAtencion,
            'FechaIngreso'      => dateFormat($this->FechaIngreso, 'd-m-Y'),
            'HoraIngreso'       => $this->HoraIngreso,
            'FechaHoraIngreso'  => $this->FechaHoraIngreso,
            'FechaEgreso'       => dateFormat($this->FechaEgreso, 'd-m-Y'),
            'HoraEgreso'        => $this->HoraEgreso,
            'MedicoIngreso'     => $this->medico->empleado->FullName,
            'ServicioIngreso'   => $this->servicio->Nombre,
            'Especialidad'      => $this->servicio->especialidad->Nombre,
        ];
    }
}
