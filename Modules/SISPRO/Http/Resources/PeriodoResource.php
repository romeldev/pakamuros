<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PeriodoResource extends JsonResource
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
            'IdPeriodo' => $this->IdPeriodo,
            'Anio' => $this->Anio,
            'Mes' => $this->Mes,
            'FechaRegistro' => $this->FechaRegistro,
            'FechaApertura' => $this->FechaApertura,
            'FechaCierre' => $this->FechaCierre,
            'IdUsuarioApertura' => $this->IdUsuarioApertura,
            'IdUsuarioCierre' => $this->IdUsuarioCierre,
            'IdUsuarioRegistro' => $this->IdUsuarioRegistro,

            'Periodo' => $this->Periodo,
            'DescripcionMes' => $this->DescripcionMes,

            'UsuarioApertura' => $this->UsuarioApertura->ApellidosNombres,
            'UsuarioCierre' => $this->UsuarioCierre->ApellidosNombres,
            'Correlativo' => $this->Correlativo,
        ];
    }
}
