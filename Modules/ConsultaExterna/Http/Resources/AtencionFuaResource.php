<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionFuaResource extends JsonResource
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
            'IdFua' => $this->IdFua,
            'NroFormato' => $this->NroFormato,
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
