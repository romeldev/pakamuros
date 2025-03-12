<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PrescripcionAtencionResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'EmerHosp' => 
                        $this->AtencionEmerHospi ? [
                            'Atencion' => $this->AtencionEmerHospi->only(['IdAtencion','IdPaciente','FechaHoraIngreso','FechaHoraEgreso','IdTipoServicio']),
                            'Evoluciones' => EvolucionPrescripcionRecetaResource::collection($this->AtencionEmerHospi->Evoluciones)
                        ] : null,
            'Evoluciones' => EvolucionPrescripcionRecetaResource::collection($this->Evoluciones)
        ];
    }
}
