<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SOPProgramacionResource extends JsonResource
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
            'id'            => $this->id,
            'sala'          => $this->sala,
            'cab_id'        => $this->cab_id,
            'solicitud_id'  => $this->solicitud_id,
            'estado_id'     => $this->estado_id,
            'estado_text'   => $this->estado->descripcion,
            'turno_id'      => $this->turno_id,
            'turno_text'    => $this->turno->descripcion,
            'orden'         => $this->orden,
            'paciente_id'   => $this->paciente_id,
            'paciente_text' => $this->paciente->FullName,
            'dni'           => $this->paciente->NroDocumento,
            'hc'            => $this->hc,
            'atencion_id'   => $this->atencion_id,
            'cuenta_id'     => $this->cuenta_id,
            'edad'          => $this->edad,
            'edad_text'     => $this->edad . ' ' . $this->tipoEdad->Codigo, // 'AÑOS
            'tipo_edad_id'  => $this->tipo_edad_id,
            'tiempo'        => $this->tiempo,
        ];
    }
}
