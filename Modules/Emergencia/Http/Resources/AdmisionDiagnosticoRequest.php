<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AdmisionDiagnosticoRequest extends JsonResource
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
            'IdDiagnostico' => $this->IdDiagnostico,
            'Codigo' => $this->Diagnostico->Codigo,
            'Descripcion' => $this->Diagnostico->Descripcion,
            'IdOrden' => $this->idordenDx,
            'Orden' => $this->Orden->Descripcion,
            'IdTipo' => $this->IdTipo,
            'Tipo' => $this->Tipo->Descripcion,
        ];
    }
}
