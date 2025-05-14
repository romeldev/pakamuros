<?php

namespace Modules\SIS\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PackageRecordResource extends JsonResource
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
            'id' => $this->IdFua,
            'lot' => $this->Lote,
            'cor' => $this->Correlativo,
            'fat' => $this->FechaAtencion,
            'fat' => $this->FechaAtencion,
            'pac' => $this->ApellidosNombres,
            'ser' => $this->CodigoPrestacion,
            'per' => $this->Periodo,
            'dig' => $this->IdDigitador,
        ];
    }
}
