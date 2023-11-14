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
            'tipoComprobante'       => $this->tipoComprobante->Descripcion,
            'idComprobantePago'     => $this->idComprobantePago,
            "documento"             => $this->comprobante->NroSerie. '-' .$this->comprobante->NroDocumento,
            'tipo_operacion'        => $this->tipo_operacion,
            'tipoOperacionText'     => $this->tipoOperacionModel->descripcion,
            'fecha'                 => $this->fecha->format('d-m-Y H:i:s'),
            'enviado'               => $this->enviado,
            'procesado'             => $this->procesado,
            'origen'                => $this->origen,
            'respuesta'             => $this->respuesta,
        ];
    }
}
