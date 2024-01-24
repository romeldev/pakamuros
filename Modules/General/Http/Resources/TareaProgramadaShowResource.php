<?php

namespace Modules\General\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TareaProgramadaShowResource extends JsonResource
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
            'id'                => $this->IdTareaProgramada,
            'Class'             => $this->Class,
            'TiempoEjecucion'   => $this->TiempoEjecucion,
            'Output'            => $this->Output,
            'UltimaEjecucion'   => $this->updated_at->format('d-m-Y H:i:s'),
        ];
    }
}
