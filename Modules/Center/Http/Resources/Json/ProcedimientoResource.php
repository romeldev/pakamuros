<?php

namespace Modules\Center\Http\Resources\Json;

use Illuminate\Http\Resources\Json\JsonResource;

class ProcedimientoResource extends JsonResource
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
            'cpms_codigo' => $this->Producto->Codigo,
            'ciex_codigo' => $this->Diagnostico->Codigo,
            'cantidad_solicitada' => $this->CantidadSolicitada,
            'cantidad_ejecutada' => $this->CantidadEjecutada,
            'resultado' => $this->Resultado,
            'observaciones' => $this->Observacion,
        ];
    }
}
