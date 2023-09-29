<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaOldShowResource extends JsonResource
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
            'IdAtencion'    => $this->IdAtencion,
            'IdEspecialidad'    => $this->IdEspecialidad,
            'EspecialidadSolicitada'  => $this->especialidad->Nombre,
            'IdUsuario'     => $this->IdUsuario,
            'IdEstado'      => $this->IdEstado,
            "EstadoItem"    => $this->estadoItem,
            'MotivoInterconsulta'    => $this->motivo,
            'IdDiagnostico'     => $this->IdDiagnostico,
            'Diagnostico'   => $this->diagnostico->Descripcion
        ];
    }
}
