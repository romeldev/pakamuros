<?php

namespace Modules\Imagenologia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionProcedimientoDatosAdicionalesResource extends JsonResource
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
