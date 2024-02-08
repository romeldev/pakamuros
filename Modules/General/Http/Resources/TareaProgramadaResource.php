<?php

namespace Modules\General\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TareaProgramadaResource extends JsonResource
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
            'DiaEjecucion'      => $this->DiaEjecucion,
            'DiaEjecucionTexto' => $this->DiaEjecucionTexto,
            'TiempoEjecucion'   => substr($this->TiempoEjecucion, 0, 5),
            'Output'            => strlen($this->Output) <= 200 ? $this->Output : substr($this->Output, 0, 200).'...',
            'UltimaEjecucion'   => optional($this->UltimaEjecucion)->format('d-m-Y H:i'),
        ];
    }
}
