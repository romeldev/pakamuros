<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CajaCajaResource extends JsonResource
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
            'idcaja' => $this->idcaja,
            'codigo' => $this->codigo,
            'descripcion' => $this->descripcion,

            'loginPC' => $this->loginPC,
            'impresoraDefault' => $this->impresoraDefault,
            'impresora2' => $this->impresora2,

            'IdTipoComprobante' => $this->IdTipoComprobante,

            'serieImpresoraDefault' => $this->serieImpresoraDefault,
            'serieImpresora2' => $this->serieImpresora2,

        ];
    }
}
