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

            "IdHistoriaSolicitada" => $this->IdHistoriaSolicitada,
            "IdAtencion"        => $this->IdAtencion,
            "IdPaciente"        => $this->paciente->IdPaciente,
            "IdServicio"        => $this->servicio->IdServicio,
            "NroArchivo"        => $this->paciente->NroHistoriaClinica,
            "FechaCita"        => dateFormat($this->FechaRequerida->format('d-m-Y').' '.$this->HoraRequerida, 'd-m-Y H:i'),
            "FechaSolicitud"   => dateFormat($this->FechaSolicitud->format('d-m-Y').' '.$this->HoraSolicitud, 'd-m-Y H:i'),
            'OperadorFiltro'    => $this->operadorFiltro,
            "Atencion"          => $this->atencion,
            'FormaPago'         => $this->atencion->tipoFinanciamiento,
            "Servicio"          => $this->servicio,
            "Paciente"          => $this->paciente,
            "PacienteNombre"    => $this->paciente->NombreCompleto,
            "UltimoMovimiento"  => $this->ultimoMovimiento,
            "FacturacionCuentaAtencion" => $this->atencion->cuenta,
            "OrdenServicio"     => $ordenServicio ?? null,
            "MontoPago"         => isset($ordenServicio->ordenServicioPago->servicioPagos) ? $ordenServicio->ordenServicioPago->servicioPagos->sum('Total') : 0
        ];
    }
}
