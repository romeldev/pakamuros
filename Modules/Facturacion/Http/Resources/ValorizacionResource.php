<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ValorizacionResource extends JsonResource
{
    public function toArray($request)
    {   
        return [
            'IdValorizacion' => $this->IdValorizacion,
            'Nombre' => $this->Nombre,
            'FechaRegistro' => $this->FechaRegistro,
            'TotalSolicitado' => $this->TotalSolicitado,
            'TotalDespachado' => $this->TotalDespachado,
            'TipoRecurso' => $this->TipoRecurso,
            'IdRecurso' => $this->IdRecurso,
            'CodigoRecurso' => $this->CodigoRecurso,
            'IdEstado' => $this->IdEstado,
            'IdUsuarioRegistro' => $this->IdUsuarioRegistro,
            'Observacion' => $this->Observacion,
            'Cumplimiento' => $this->Cumplimiento,
        ];
    }
}
