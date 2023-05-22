<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexRegistroResource extends JsonResource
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
            'IdRegistro' => $this->IdRegistro,
            'IdKardex' => $this->IdKardex,
            'TipoRecurso' => $this->TipoRecurso,
            'IdRecurso' => $this->IdRecurso,
            'IdItem' => $this->IdItem,
            'IdEmpleado' => $this->IdEmpleado,
            'Fecha' => $this->Fecha,
            'Hora' => $this->Hora,
            'Cantidad' => $this->Cantidad,
        ];
    }
}
