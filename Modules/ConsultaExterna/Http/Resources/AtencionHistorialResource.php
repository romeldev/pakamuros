<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionHistorialResource extends JsonResource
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
