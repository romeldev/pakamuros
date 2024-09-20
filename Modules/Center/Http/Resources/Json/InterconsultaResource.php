<?php

namespace Modules\Center\Http\Resources\Json;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $dx = $this->InterconsultaDiagnosticos->first();
        return [
            // 'especialidad_id' => $this->IdEspecialidadSolicitada,
            'especialidad_id' => 3,
            'ciex_codigo' => $dx->Diagnostico->Codigo,
            'motivo' => $this->MotivoInterconsulta->Descripcion,
            'resumen' => $this->Resumen,
        ];
    }
}
