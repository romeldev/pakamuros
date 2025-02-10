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

            'UsuarioApertura' => $this->nombreResponsable($this->UsuarioApertura),
            'UsuarioCierre' => $this->nombreResponsable($this->UsuarioCierre),
            'Correlativo' => $this->Correlativo,
        ];
    }

    public function nombreResponsable($user)
    {
        $nombre = explode(' ', $user->Nombres)[0];
        $apellido = $user->ApellidoPaterno;
        return implode(' ', [$nombre, $apellido]);
    }
}
