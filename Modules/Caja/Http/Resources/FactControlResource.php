<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FactControlResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                    => $this->id,
            'id_tipo_comprobante'   => $this->id_tipo_comprobante,
            'idComprobantePago'     => $this->idComprobantePago,
            'tipo_operacion'        => $this->tipo_operacion,
            'fecha'                 => $this->fecha,
            'enviado'               => $this->enviado,
            'procesado'             => $this->procesado,
            'origen'                => $this->origen,
            'respuesta'             => $this->respuesta,
        ];
    }
}
