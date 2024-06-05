<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RQCardiologicoListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdSeguimiento' => $this->IdSeguimiento,
            'IdTipo' => $this->IdTipo,
            'Tipo' => $this->tipo->Descripcion,
            'IdCuenta' => $this->IdCuenta,
            'IdPaciente' => $this->IdPaciente,
            'IdEspecialidad' => $this->IdEspecialidad,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdProcedimiento' => $this->IdProcedimiento,
            'DescripcionEKG' => $this->DescripcionEKG,
        ];
    }
}
