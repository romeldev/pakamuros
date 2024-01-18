<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CitaAsignadaResource extends JsonResource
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
            "id"                => $this->id,
            "cita_id"           => $this->cita_id,
            "atencion_id"       => $this->atencion_id,
            "atencion_cuenta_id"=> $this->atencion_cuenta_id,
            "paciente_id"       => $this->paciente_id,
            "medico_id"         => $this->medico_id,
            "especialidad_id"   => $this->especialidad_id,
            "servicio_id"       => $this->servicio_id,
            "empleado_id"       => $this->empleado_id,
            "hc"                => $this->hc,
            "digito_hc"         => $this->digito_hc,
            "estado_busqueda_id"=> $this->estado_busqueda_id,
            "gestion_id"        => $this->gestion_id,
            "motivo_hc_no_ubicada_id"=> $this->motivo_hc_no_ubicada_id,
            "observacion"       => $this->observacion,
            "fecha_cita"        => dateFormat($this->fecha_cita->format('d-m-Y').' '.$this->hora_cita, 'd-m-Y H:i'),
            "hora_cita"         => $this->hora_cita,
            "turno"             => $this->turno,
            'operadorFiltro'    => $this->operadorFiltro,
            "atencion"          => $this->atencion,
            'forma_pago'         => $this->atencion->formaPago,
            "servicio"          => $this->servicio,
            "paciente"          => $this->paciente,
            "pacienteNombre"    => $this->paciente->ApellidoPaterno.' '.$this->paciente->ApellidoMaterno.' '.$this->paciente->PrimerNombre,
            "cita"              => $this->cita,
            "ultimoMovimiento"  => $this->ultimoMovimiento,
            "facturacionCuentaAtencion" => $this->facturacionCuentaAtencion,
        ];
    }
}
