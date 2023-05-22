<?php

namespace Modules\Repo\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RepoDiagnosticoResource extends JsonResource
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
            'Descripcion' => $this->Descripcion,
            'Codigo' => $this->Codigo,
        ];
    }
}
