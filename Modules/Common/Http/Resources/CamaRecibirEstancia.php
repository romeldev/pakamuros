<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CamaRecibirEstancia extends JsonResource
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
            'IdEstancia' => $this->IdEstancia,
            'Recibido' => $this->Recibido,
            'FechaRegistro' => $this->FechaRegistro,

            'Cama' => $this->Cama->Codigo,


            'ConOxigeno' => $this->Cama->ConOxigeno ?? null,
            'ConVentilador' => $this->Cama->ConVentilador ?? null,
            'EquipoMulti' => $this->Cama->EquipoMulti ?? null,
            'MonitorFetal' => $this->Cama->MonitorFetal ?? null,
            'BombaInfusion' => $this->Cama->BombaInfusion ?? null,
            'IdCamasConOxigeno' => $this->Cama->IdCamasConOxigeno ?? null,
            'IdCamasConVentilador' => $this->Cama->IdCamasConVentilador ?? null,
            
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'IdPaciente' => $this->Atencion->IdPaciente,

            'NumeroHistoria' => $this->Atencion->Paciente->NumeroHistoria,
            'ApellidosNombres' => $this->Atencion->Paciente->ApellidosNombres,
        ];
    }
}
