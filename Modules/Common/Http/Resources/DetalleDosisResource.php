<?php

namespace Modules\Common\Http\Resources;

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
            'IdDetalleDosis' => $this->IdDetalleDosis,
            'idRecetaDetalleUlima' => $this->idRecetaDetalleUlima,
            'Dosis' => $this->Dosis,
            'FechaRegistro' => $this->FechaRegistro,
            'Estado' => $this->Estado,
            'IdItem' => $this->IdItem,
        ];
    }
}
