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
            'atencion_id'        => $this->IdAtencion,
            'fecha_cita'        => $this->FechaIngreso,
            'hora_cita'         => $this->HoraIngreso,
            'paciente_id'        => $this->IdPaciente,
            "pacienteNombre"    => $this->paciente->ApellidoPaterno.' '.$this->paciente->ApellidoMaterno.' '.$this->paciente->PrimerNombre,
            'IdCuentaAtencion'  => $this->IdCuentaAtencion,
            'IdTipoServicio'    => $this->IdTipoServicio,
            'IdOrigenAtencion'  => $this->IdOrigenAtencion,
            'servicio_id'       => $this->IdServicioIngreso,
            'idEstadoAtencion'  => $this->idEstadoAtencion,
            'servicio'          => $this->servicioIngreso,
            'paciente'          => $this->paciente,
            'forma_pago'         => $this->formaPago,
            'hc'                => $this->paciente->NroHistoriaClinica,
            "ultimoMovimiento"  => $this->ultimoMovimiento,
            'facturacionCuentaAtencion' => $this->facturacionCuentasAtencion
        ];
    }
}
