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
            "FechaReceta" => $this->FechaReceta,
            "idCuentaAtencion" => $this->idCuentaAtencion,
            "idServicioReceta" => $this->idServicioReceta,
            "idEstado" => $this->idEstado,
            "DocumentoDespacho" => $this->DocumentoDespacho,
            "idComprobantePago" => $this->idComprobantePago,
            "idMedicoReceta" => $this->idMedicoReceta,
            "fechaVigencia" => $this->fechaVigencia,
            "IdVisitaMedica" => $this->IdVisitaMedica,
            "IdEvolucion" => $this->IdEvolucion,
            "IdAtencion" => $this->IdAtencion,
            "SecuenciaEstancia" => $this->SecuenciaEstancia,
            "detalles" => $this->detalles
        ];
    }
}
