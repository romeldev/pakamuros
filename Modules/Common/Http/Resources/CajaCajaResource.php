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
            'IdCaja' => $this->IdCaja,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Descripcion,

            'loginPC' => $this->loginPC,
            'ImpresoraDefault' => $this->ImpresoraDefault,
            'Impresora2' => $this->Impresora2,

            'idTipoComprobante' => $this->idTipoComprobante,
            // 'nombreComprobante' => $this->tipoComprobante->Descripcion,

            'SerieImpresoraDefault' => $this->SerieImpresoraDefault,
            'SerieImpresora2' => $this->SerieImpresora2,

        ];
    }
}
