<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VisitaDiagnosticoResource extends JsonResource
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
            'IdVisitaDiagnostico' => $this->IdVisitaDiagnostico,
            'IdVisitaMedica' => $this->IdVisitaMedica,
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
