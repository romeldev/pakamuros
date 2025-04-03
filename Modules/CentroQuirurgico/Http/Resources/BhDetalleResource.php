<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BhDetalleResource extends JsonResource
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
            'IdBhDetalle' => $this->IdBhDetalle,
            'IdBalanceHidrico' => $this->IdBalanceHidrico,
            'IdParametro' => $this->IdParametro,
            'Valor' => $this->Valor,
            'Tipo' => $this->Parametro->Tipo,
            //'Codigo' => $this->Parametro->Codigo,
            'Fecha' => $this->Fecha->format('d/m/Y H:i'),
            'Turno' => $this->Turno,
            'Usuario' => $this->Usuario->Nombres.' '.$this->Usuario->ApellidoPaterno,
            'IdUsuario' => $this->IdUsuario,
        ];

        
    }

}
