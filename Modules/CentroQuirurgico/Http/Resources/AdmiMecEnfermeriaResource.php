<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AdmiMecEnfermeriaResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdMedicamentoEnfermeria' => $this->IdMedicamentoEnfermeria,
            'IdProgramacion' => $this->Programacion->IdProgramacion ?? null,
            'IdReceta' => $this->IdReceta,
           //  'IdReceta' => $this->Recetas->IdReceta ?? null,
         //   'Nombre' => $this->Instrumentos->Nombre?? null,
            'Cantidad' => $this->CantidadUsada,
            'Observaciones' => $this->Observaciones,
            'ObservacionesMedicamentos' => $this->ObservacionesMedicamentos,
            'FechaCreacion' => $this->FechaCreacion,
            'IdInstrumentoEnfermeria'=> $this->IdInstrumentoEnfermeria,
            'Contenido'=> $this->Contenido,
             'CantidadUsada'=> $this->CantidadUsada,



            // 'Descripcion' => $this->Procedencia,
            // 'CantidadPiezas'=> $this->Cantidad,
            // 'Nombre'=> $this->Nombre,

        ];
    }
}
