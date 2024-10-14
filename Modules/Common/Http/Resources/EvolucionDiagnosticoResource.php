<?php

namespace Modules\Common\Http\Resources;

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
            'Codigo' =>     optional($this->Diagnostico)->Codigo,
            'CodigoSis' =>  optional($this->Diagnostico)->CodigoSis,
            'SubClasificacionDx' => $this->SubClasificacionDx->Descripcion,
            'OrdenDx' => $this->OrdenDx->Descripcion,
        ];
    }
}
