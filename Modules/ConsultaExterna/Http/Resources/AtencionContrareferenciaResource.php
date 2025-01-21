<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionContrareferenciaResource extends JsonResource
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
            'IdSolicitud' => $this->IdSolicitud,
            'IdRefcon' => $this->IdRefcon,
            'Numero' => $this->Numero,
            'IdEstado' => $this->IdEstado,
            'IsSent' => $this->IsSent,
            'IsSigned' => $this->IsSigned,
            'Estado' => $this->Estado->only([
                'IdEstado',
                'Descripcion',
                'Color',
            ]),
        ];
    }
}
