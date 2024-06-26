<?php

namespace Modules\HL7\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HL7Resource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdMessage' => $this->IdMessage,
            'Type' => $this->Type,
            'Message' => $this->Message,
            'MessageResponse' => $this->MessageResponse,
            'OriAddress' => $this->OriAddress,
            'DestAddress' => $this->DestAddress,
            'IdCuenta' => $this->IdCuenta,
            'IdReceta' => $this->IdReceta,
            'IdItem' => $this->IdItem,
        ];
    }
}
