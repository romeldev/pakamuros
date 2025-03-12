<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\RecetaFarmResource;

class RecetaAtencionResource extends JsonResource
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
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'EmerHosp' => $this->AtencionEmerHospi ? [
                            'Atencion' => $this->AtencionEmerHospi->only(['IdAtencion','IdPaciente','FechaHoraIngreso','FechaHoraEgreso','IdTipoServicio']),
                            'Evoluciones' => EvolucionRecetaResource::collection($this->AtencionEmerHospi->Evoluciones)
                        ] : null,

            'Evoluciones' => EvolucionRecetaResource::collection($this->Evoluciones)
        ];
    }
}
