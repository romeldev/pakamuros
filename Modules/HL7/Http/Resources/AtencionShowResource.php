<?php

namespace Modules\HL7\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionShowResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuentaAtencion,
            'RecetasServ' =>  RecetaServResource::collection($this->RecetasServ),
        ];
    }
}
