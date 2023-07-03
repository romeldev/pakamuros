<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuaAtencionResource extends JsonResource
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
            'IdFuaAtencion' => $this->IdFuaAtencion,
            'NroFormato' => $this->NroFormato,
            'NroHistoria' => $this->Atencion->Paciente->NroHistoria,
            'ApellidosNombres' => $this->Atencion->Paciente->ApellidosNombres,
            'FechaAtencion' => $this->FechaAtencion,
            'NroDocumento' => $this->Atencion->Paciente->NroDocumento,
            'IdCuenta' => $this->Atencion->IdCuenta,
        ];
    }
}
