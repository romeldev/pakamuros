<?php

namespace Modules\HL7\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HL7\Models\ADT;
use Modules\HL7\Models\ORM;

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
            'ADT' => HL7Resource::make(ADT::build($this->IdPaciente, $this->IdCuentaAtencion)),
            // 'ORM' => HL7Resource::make(ORM::build($this->IdCuentaAtencion)),
        ];
    }
}
