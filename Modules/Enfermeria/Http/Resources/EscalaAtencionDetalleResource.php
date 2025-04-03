<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EscalaAtencionDetalleResource extends JsonResource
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

            'IdEscalaAtencionDetalle' => $this->IdEscalaAtencionDetalle,
            'IdEscalaAtencion' => $this->IdEscalaAtencion,

            'IdSubescala' => $this->IdSubescala,
            'nombreSubescala' => $this->subescala->Descripcion ?? null,
            'ColorPuntaje' =>$this->rangos->Color ?? null,
            'Rango' =>$this->rangos->Descripcion ?? null,
            'Comentario' => $this->Comentario,
            'Puntaje' => $this->Puntaje,

            'camposDetalle' => EscalaCampoDetalleResource::collection($this->camposDetalle),
        ];

    }

}
