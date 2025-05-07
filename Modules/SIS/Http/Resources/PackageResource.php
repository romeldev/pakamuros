<?php

namespace Modules\SIS\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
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
            'IdPaquete' => $this->IdPaquete,
            'Periodo' => $this->Periodo->Descripcion,
            'Atenciones' => $this->Resumen->CantATE,
            'Nombre' => $this->Nombre,
            'SentStatus' => $this->PackageProcess->SentStatus,
            'CheckStatus' => $this->PackageProcess->CheckStatus,
            'Finished' => $this->PackageProcess->Finished,
            'StatusProcessCode' => $this->PackageProcess->CheckResponse['data']['proceso']['codigo'] ?? null,
        ];
    }
}
