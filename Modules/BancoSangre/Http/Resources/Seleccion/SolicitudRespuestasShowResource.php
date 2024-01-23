<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudRespuestasShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $this->load('respuestasExaminador.preguntavf');
        // $respuestas = $this->respuestasExaminador->sortBy('preguntavf.orden_pregunta');
        return [
            'SolicitudId' => $this->id,
            'IdTipoSexo' => $this->postulante->IdTipoSexo,
            'Respuestas' => RespuestaEncuestaResource::collection($this->respuestasExaminador),
        ];
    }
}
