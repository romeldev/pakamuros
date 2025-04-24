<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleDosisResource extends JsonResource
{
    /**
     * Transforma el recurso en un array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdDetalleDOsis' => $this->IdDetalleDOsis,
            'idRecetaDetalleUlima' => $this->idRecetaDetalleUlima,
            'Dosis' => $this->Dosis,
            'FechaRegistro' => $this->FechaRegistro,
            'HoraRegistro' => $this->HoraRegistro,
            'Estado' => $this->Estado,
            'IdItem' => $this->IdItem,
        ];
    }
}
