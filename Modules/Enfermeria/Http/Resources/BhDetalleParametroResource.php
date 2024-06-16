<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BhDetalleParametroResource extends JsonResource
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
            /*'IdBhDetalle' => $this->IdBhDetalle,
            'IdBalanceHidrico' => $this->IdBalanceHidrico,*/
            'IdParametro' => $this->IdParametro,
            'Parametro' => $this->Parametro->Nombre,
            'Codigo' => $this->Parametro->Codigo,
            'Turno' => $this->TurnoNumeric,
            'Total' => $this->Total,
        ];

        
    }

}
