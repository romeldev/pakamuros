<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ResumenResource extends JsonResource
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
            'IdResumen' => $this->IdResumen,
            'NombrePaquete' => $this->NombrePaquete,
            'EstadoEnvio' => $this->Paquete->EstadoEnvio,
            'EstadoPaquete' => $this->Paquete->Estado,
            'RespuestaEnvio' => $this->Paquete->Respuesta,
        ];
    }
}
