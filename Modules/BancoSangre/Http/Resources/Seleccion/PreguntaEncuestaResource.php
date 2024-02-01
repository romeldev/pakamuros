<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

use Illuminate\Http\Resources\Json\JsonResource;

class PreguntaEncuestaResource extends JsonResource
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
            "id"                      => null,
            "preguntavf_id"           => $this->id,
            "solicitud_id"            => null,
            "respuesta"               => $this->type == 'boolean' ? (bool) $this->respuesta : $this->respuesta,
            "updated"                 => false,
            "respuestasRePregunta"    => $this->respuestasRePregunta,
            "orden_pregunta"          => $this->orden_pregunta,
            "title"                   => $this->title,
            "type"                    => $this->type,
            "pregunta"                => $this->pregunta,
            "tiene_repregunta"        => $this->tiene_repregunta,
            "n_campos_res_repregunta" => $this->n_campos_res_repregunta,
            "repregunta"              => $this->repregunta,
            "catalogo_id"             => $this->catalogo_id,
            "tipo_sexo_id"            => $this->tipo_sexo_id
        ];
    }
}
