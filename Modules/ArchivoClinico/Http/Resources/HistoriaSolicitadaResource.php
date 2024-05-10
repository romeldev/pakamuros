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
        $ordenServicio = $this->atencion->ordenesServicio->first();

        return [

            "idHistoriaSolicitada" => $this->IdHistoriaSolicitada,
            "atencion_id"       => $this->IdAtencion,
            "paciente_id"       => $this->paciente->IdPaciente,
            "servicio_id"       => $this->servicio->IdServicio,
            "hc"                => $this->paciente->NroHistoriaClinica,
            "fecha_cita"        => dateFormat($this->FechaRequerida->format('d-m-Y').' '.$this->HoraRequerida, 'd-m-Y H:i'),
            "fecha_solicitud"   => dateFormat($this->FechaSolicitud->format('d-m-Y').' '.$this->HoraSolicitud, 'd-m-Y H:i'),
            'operadorFiltro'    => $this->operadorFiltro,
            "atencion"          => $this->atencion,
            'forma_pago'         => $this->atencion->tipoFinanciamiento,
            "servicio"          => $this->servicio,
            "paciente"          => $this->paciente,
            "pacienteNombre"    => $this->paciente->ApellidoPaterno.' '.$this->paciente->ApellidoMaterno.' '.$this->paciente->PrimerNombre,
            "ultimoMovimiento"  => $this->ultimoMovimiento,
            "facturacionCuentaAtencion" => $this->atencion->cuenta,
            "ordenServicio"     => $ordenServicio ?? null,
            "montoPago"         => isset($ordenServicio->ordenServicioPago->servicioPagos) ? $ordenServicio->ordenServicioPago->servicioPagos->sum('Total') : 0
        ];
    }
}
