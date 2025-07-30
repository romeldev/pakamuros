<?php

namespace Modules\SIS\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PackageShowResource extends JsonResource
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
            'IdPeriodo' => $this->IdPeriodo,
            'Correlativo' => $this->Correlativo,
            'Nota' => $this->Nota,
            'Fuas' => PackageRecordResource::collection($this->Fuas),
        ];
    }
}
