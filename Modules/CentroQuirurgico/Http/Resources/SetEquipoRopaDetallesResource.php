<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SetEquipoRopaDetallesResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdSetEquipoRopaDetalles' => $this->IdSetEquipoRopaDetalles,
            'IdSetEquipoRopa' => $this->IdSetEquipoRopa,
            'Procedencia' => $this->Procedencia,

            'Cantidad' => $this->Cantidad,
            'Contenido' => $this->Contenido,
            'Observaciones' => $this->Observaciones,
           // 'Nombre' => $this->Instrumentos->Nombre ?? null,
            'TotalPiezas' => $this->TotalPiezas,
            'FechaCreacion' => $this->FechaCreacion,
            'IdInstrumentoEnfermeria' => $this->IdInstrumentoEnfermeria,
            'Descripcion' => $this->Procedencia,
            'CantidadPiezas'=> $this->Cantidad,
            'Nombre'=> $this->Nombre,

        ];
    }
}
