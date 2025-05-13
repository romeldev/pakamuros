<?php

namespace Modules\Topico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class MotivoTopicoResource extends JsonResource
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
            'IdMotivo' => $this->IdMotivo ?? null,
            'IdAtencion' => $this->IdAtencion ?? null,
            'Motivo' => $this->Motivo ?? null,
        ];
    }
}
