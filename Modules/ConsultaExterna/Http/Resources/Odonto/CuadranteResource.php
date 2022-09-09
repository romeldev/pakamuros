<?php

namespace Modules\ConsultaExterna\Http\Resources\Odonto;

use Illuminate\Http\Resources\Json\JsonResource;

class CuadranteResource extends JsonResource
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
            $this->cuadrante => [
                'id'             => $this->id,
                'odontograma_id' => $this->odontograma_id,
                'posicion'       => $this->posicion,
                'cuadrante'      => $this->cuadrante,
                'tipo_raiz_id'   => $this->tipo_raiz_id,
                'tipo_raiz'      => $this->tipoRaiz,
                'tipo_oclusal_id' => $this->tipo_oclusal_id,
                'tipo_oclusal'   => $this->tipoOclusal,
            ]
        ];
    }
}
