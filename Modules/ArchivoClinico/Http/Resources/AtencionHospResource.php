<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionHospResource extends JsonResource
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
            'IdAtencion'        => $this->IdAtencion,
            'fecha_cita'        => $this->FechaIngreso,
            'IdPaciente'        => $this->IdPaciente,
            'IdCuentaAtencion'  => $this->IdCuentaAtencion,
            'IdTipoServicio'    => $this->IdTipoServicio,
            'IdOrigenAtencion'  => $this->IdOrigenAtencion,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'idEstadoAtencion'  => $this->idEstadoAtencion,
            'servicio'          => $this->servicioIngreso,
            'paciente'          => $this->paciente,
            'formaPago'         => $this->formaPago,
            'hc'                => $this->paciente->NroHistoriaClinica,
            'facturacionCuentasAtencion' => $this->facturacionCuentasAtencion
        ];
    }
}
