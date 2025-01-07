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
            'IdPaciente' => $this->IdPaciente,
            'IdCuenta' => $this->IdCuenta,
            'IdReceta' => $this->IdReceta,
            'IdItem' => $this->IdItem,
            'FillerOrderNumber' => $this->FillerOrderNumber,
            'IdMessageParent' => $this->IdMessageParent,
            'Procesado' => $this->Procesado,
            'Response' => $this->hl7Response,
            'Response' => $this->hl7Response->idValue() ? HL7Resource::make($this->hl7Response) : null,
        ];
    }
}
