<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HistoriaSolicitadaResource extends JsonResource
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
            "idHistoriaSolicitada"           => $this->IdHistoriaSolicitada,
            "atencion_id"       => $this->IdAtencion,
            "paciente_id"       => $this->paciente->IdPaciente,
            "servicio_id"       => $this->servicio->IdServicio,  //dfgfd
            //"empleado_id"       => $this->empleado_id,
            "hc"                => $this->paciente->NroHistoriaClinica,
            "fecha_cita"        => dateFormat($this->FechaRequerida->format('d-m-Y').' '.$this->HoraRequerida, 'd-m-Y H:i'),
            "fecha_solicitud"   => dateFormat($this->FechaSolicitud->format('d-m-Y').' '.$this->HoraSolicitud, 'd-m-Y H:i'),
            //"hora_cita"         => $this->hora_cita,
            //"turno"             => $this->turno,
            'operadorFiltro'    => $this->operadorFiltro,
            "atencion"          => $this->atencion,
            'forma_pago'         => $this->atencion->tipoFinanciamiento,
            "servicio"          => $this->servicio,
            "paciente"          => $this->paciente,
            "pacienteNombre"    => $this->paciente->ApellidoPaterno.' '.$this->paciente->ApellidoMaterno.' '.$this->paciente->PrimerNombre,
            //"cita"              => $this->cita,
            "ultimoMovimiento"  => $this->ultimoMovimiento,
            "facturacionCuentaAtencion" => $this->atencion->cuenta,
            "ordenServicio"     => $this->atencion->ordenesServicio
        ];
    }
}
