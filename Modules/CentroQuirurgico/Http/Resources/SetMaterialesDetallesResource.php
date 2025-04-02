<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SetMaterialesDetallesResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdSetMaterialesDetalles' => $this->IdSetMaterialesDetalles,
            'IdSetMateriales' => $this->SetMateriales->IdSetMateriales ?? null,
           //  'IdInstrumento' => $this->Instrumentos->IdInstrumento ?? null,
          //   'IdTipoInstrumento' => $this->Tipos->IdTipoInstrumento ?? null,
             'Cantidad' => $this->Cantidad,
             'Contenido' => $this->Contenido,
             'Observaciones' => $this->Observaciones,
           // 'Nombre' => $this->Instrumentos->Nombre?? null,
            'TotalPiezas' => $this->TotalPiezas,
            'FechaCreacion' => $this->FechaCreacion,
            'IdInstrumentoEnfermeria'=> $this->IdInstrumentoEnfermeria,
            'Descripcion' => $this->Procedencia,
            'CantidadPiezas'=> $this->Cantidad,
            'Nombre'=> $this->Nombre,

        ];
    }
}
