<?php

namespace Modules\Emergencia\Http\Resources;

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
            'Diagnostico' => $this->diagnostico->Descripcion,
            'Codigo' => $this->diagnostico->Codigo,
            'SubClasificacionDx' => $this->subClasificacionDx->Descripcion,
            'OrdenDx' => $this->ordenDx->Descripcion,
        ];
    }
}
