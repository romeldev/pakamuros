<?php

namespace Modules\Procedimiento\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudProcedimientoResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'DescripcionMotivo' => $this->DescripcionMotivo,
            'DescripcionProcedimiento' => $this->DescripcionProcedimiento,
            'DescripcionResultado' => $this->DescripcionResultado,
            'Recomendaciones' => $this->Recomendaciones,
        ];
    }

}
