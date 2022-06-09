<?php

namespace Modules\BancoSangre\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BSRespuestaEncResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $pregunta = $this->preguntavf;
        return [
            "id"                      => $this->id,
            "preguntavf_id"           => $this->preguntavf_id,
            "solicitud_id"            => $this->solicitud_id,
            "respuesta"               => $pregunta->type == 'boolean' ? (bool) $this->respuesta : $this->respuesta,
            "updated"                 => $this->updated,
            "respuestasRePregunta"    => $this->respuestasRePregunta,
            "orden_pregunta"          => $pregunta->orden_pregunta,
            "title"                   => $pregunta->title,
            "type"                    => $pregunta->type,
            "pregunta"                => $pregunta->pregunta,
            "tiene_repregunta"        => $pregunta->tiene_repregunta,
            "n_campos_res_repregunta" => $pregunta->n_campos_res_repregunta,
            "repregunta"              => $pregunta->repregunta,
            "catalogo_id"             => $pregunta->catalogo_id,
            "tipo_sexo_id"            => $pregunta->tipo_sexo_id
        ];
        return parent::toArray($request);
    }
}
