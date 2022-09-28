<?php

namespace Modules\ConsultaExterna\Http\Resources\Odonto;

use Illuminate\Http\Resources\Json\JsonResource;

class PreProcDienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $diente = $this[0]->diente;
        return [
            'id'               => $diente->id,
            'odontograma_id'   => $diente->odontograma_id,
            'posicion'         => $diente->posicion,
            'cuadrante'        => $diente->cuadrante,
            'cuadrante_text'   => $diente->cuadrante_text,
            'tipo_raiz_id'     => $diente->tipo_raiz_id,
            'tipo_raiz'        => new TipoRaizResource($diente->tipoRaiz),
            'tipo_oclusal_id'  => $diente->tipo_oclusal_id,
            'tipo_oclusal'     => new TipoOclusalResource($diente->tipoOclusal),
            'condiciones'      => $this->map(function ($condicion) {
                return new DienteCondResource($condicion);
            }),
        ];
    }
}
