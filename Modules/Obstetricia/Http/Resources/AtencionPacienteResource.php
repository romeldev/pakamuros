<?php

namespace Modules\Obstetricia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionPacienteResource extends JsonResource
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
            'Paciente' => $this->Paciente->ApellidosNombres,
            'IdCuenta' => $this->IdCuenta,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,

            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'MedicoIngreso' => $this->MedicoIngreso->Empleado->ApellidosNombres,
            'IdTipoServicio' => $this->IdTipoServicio,

            //'Triaje' => new TriajeCeResource($this->AtencionCe),
        ];
    }
}
