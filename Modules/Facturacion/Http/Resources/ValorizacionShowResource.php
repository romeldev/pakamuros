<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ValorizacionShowResource extends JsonResource
{
    public function toArray($request)
    {   
        return [
            'IdValorizacion' => $this->IdValorizacion,
            'Nombre' => $this->Nombre,
            'FechaRegistro' => $this->FechaRegistro,
            'TotalSolicitado' => $this->TotalSolicitado,
            'TotalEntregado' => $this->TotalEntregado,
            'TipoRecurso' => $this->TipoRecurso,
            'IdRecurso' => $this->IdRecurso,
            'CodigoRecurso' => $this->CodigoRecurso,
            'IdEstado' => $this->IdEstado,
            'IdUsuarioRegistro' => $this->IdUsuarioRegistro,
            'Observacion' => $this->Observacion,

            'Detalles' => ValorizacionDetalleResource::collection($this->ValorizacionDetalles),
        ];
    }
}
