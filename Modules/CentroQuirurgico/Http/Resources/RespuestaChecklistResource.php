<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RespuestaChecklistResource extends JsonResource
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
            'IdRespuesta' => $this->IdRespuesta,
            'Respuesta' => $this->Respuesta,
            'IdSolicitud' => $this->IdSolicitud,

            
        ];

        
    }

}
