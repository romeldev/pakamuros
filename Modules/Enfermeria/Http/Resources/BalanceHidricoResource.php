<?php

namespace Modules\Enfermeria\Http\Resources;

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
            'IdEstanciaHospitalaria' => $this->IdEstanciaHospitalaria,
            'IdUsuarioApertura' => $this->IdUsuarioApertura,
            'IdUsuarioCierre' => $this->IdUsuarioCierre,
            'FechaApertura' => $this->FechaApertura,
            'FechaCierre'   => $this->FechaCierre,

        ];
    }
}
