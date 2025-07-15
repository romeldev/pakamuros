<?php

namespace Modules\Procedimiento\Http\Resources;

use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Illuminate\Http\Resources\Json\JsonResource;

class DiagnosticoResource extends JsonResource
{

    public function toArray($request)
    {   
        $codigo = $this->SubClasificacionDx->Codigo;
        $subClasificacion = SubClasificacionDx::where('IdClasificacionDx',ClasificacionDx::ATENCION_CONSULTA_EXTERNA)
                                                ->where('Codigo', $codigo)
                                                ->first();
        return [
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdSubClasificacionDx' => $subClasificacion->IdSubclasificacionDx,
            'IdClasificacionDx' => ClasificacionDx::ATENCION_CONSULTA_EXTERNA,
            'Codigo' => $this->Diagnostico->CodigoCIE10,
            'Descripcion' => $this->Diagnostico->Descripcion,
        ];
    }

}
