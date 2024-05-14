<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuzonAtencionResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'Fecha' => $this->FechaHoraEgreso,


            'NroHistoria' => $this->Paciente->NumeroHistoria,
            'NroArchivo' => $this->Paciente->NumeroArchivo,
            'Paciente' => $this->Paciente->ApellidosNombres,

            'Estado' => $this->Estado,

            'Servicio' => $this->ServicioIngreso->Nombre,
            'Medico' => $this->MedicoIngreso->Empleado->ApellidosNombres,

            'IdFua' => $this->Fua->IdFua,

            'Responsable' => $this->Fua->FuaResponsable->Empleado->ApellidosNombres,
        ];
    }
}
