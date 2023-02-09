<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaResource extends JsonResource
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
            'idReceta' => $this->idReceta,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'puntoCargaText' => $this->puntoCarga->Descripcion,
            "FechaReceta" => $this->FechaReceta->format('Y-m-d H:i:s'),
            "idCuentaAtencion" => $this->idCuentaAtencion,
            "pacienteText" => $this->atencion->paciente->ApellidosNombres,
            "idServicioReceta" => $this->idServicioReceta,
            "idEstado" => $this->idEstado,
            "estadoText" => $this->estado->Estado,
            "DocumentoDespacho" => $this->DocumentoDespacho,
            "idComprobantePago" => $this->idComprobantePago,
            "idMedicoReceta" => $this->idMedicoReceta,
            "fechaVigencia" => $this->fechaVigencia->format('Y-m-d'),
            "IdVisitaMedica" => $this->IdVisitaMedica,
            "IdEvolucion" => $this->IdEvolucion,
            "IdAtencion" => $this->IdAtencion,
            "SecuenciaEstancia" => $this->SecuenciaEstancia,
            "detalles" => RecetaDetalleResource::collection($this->detalles),
        ];
    }
}
