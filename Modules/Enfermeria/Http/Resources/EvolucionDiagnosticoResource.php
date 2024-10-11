<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvolucionDiagnosticoResource extends JsonResource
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
            'IdEvolucionDiagnostico' => $this->IdEvolucionDiagnostico,
            'IdEvolucion' => $this->IdEvolucion,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdSubClasificacionDx' => $this->IdSubClasificacionDx,
            'IdOrdenDx' => $this->IdOrdenDx,
            'IdClasificacionDx' => $this->IdClasificacionDx,

            // Relaciones
            'Diagnostico' => optional($this->Diagnostico)->Descripcion,
            'Codigo' => optional($this->Diagnostico)->Codigo,
            'SubClasificacionDx' => $this->SubClasificacionDx->Descripcion,
            'OrdenDx' => $this->OrdenDx->Descripcion,
        ];
    }
}
