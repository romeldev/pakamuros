<?php

namespace Modules\Obstetricia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BalanceHidricoResource extends JsonResource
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
            'IdBalanceHidrico' => $this->IdBalanceHidrico,
            'IdAtencion' => $this->IdAtencion,
            'Peso'  => $this->Peso,
            'Sc'    => $this->Sc,
            'IdEstanciaHospitalaria' => $this->IdEstanciaHospitalaria,
            'IdUsuarioApertura' => $this->IdUsuarioApertura,
            'IdUsuarioCierre' => $this->IdUsuarioCierre,
            'FechaApertura' => $this->FechaApertura ? $this->FechaApertura->format('d/m/Y H:i') : '',
            'FechaCierre'   => $this->FechaCierre ? $this->FechaCierre->format('d/m/Y H:i') : '',
            'UsuarioApertura' => $this->UsuarioApertura->ApellidosNombres,
            'UsuarioCierre' => $this->UsuarioCierre->ApellidosNombres,
            'Estancia'  => $this->Estancia->Servicio->Nombre ?? null,

        ];
    }
}
