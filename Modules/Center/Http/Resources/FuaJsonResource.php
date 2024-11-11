<?php

namespace Modules\Center\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuaJsonResource extends JsonResource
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
            'IdFuaJson' => $this->IdFuaJson,
            'IdFua' => $this->IdFua,
            'Guid' => $this->Guid,
            'Payload' => $this->Payload,
            'Status' => $this->Status,
            'ResponseCode' => $this->ResponseCode,
            'ResponsePayload' => $this->ResponsePayload,
            'SentAt' => $this->SentAt,
            'StatusCheckedAt' => $this->StatusCheckedAt,
            'StatusPayload' => $this->StatusPayload,


            'FuaNumero' => implode('-', [$this->Fua->Lote, $this->Fua->Correlativo]),
        ];
    }
}
