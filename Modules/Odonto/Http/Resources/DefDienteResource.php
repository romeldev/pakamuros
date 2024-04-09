<?php

namespace Modules\Odonto\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DefDienteResource extends JsonResource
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
            'id'               => $this->id,
            'odontograma_id'   => $this->odontograma_id,
            'posicion'         => $this->posicion,
            'cuadrante'        => $this->cuadrante,
            'cuadrante_text'   => $this->cuadrante_text,
            'tipo_raiz_id'     => $this->tipo_raiz_id,
            'tipo_raiz'        => RaizResource::make($this->Raiz),
            'tipo_oclusal_id'  => $this->tipo_oclusal_id,
            'tipo_oclusal'     => OclusalResource::make($this->Oclusal),
            'condiciones'      => []
        ];
    }
}
