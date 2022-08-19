<?php

namespace Modules\Hospitalizacion\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class HospOrdenResource extends JsonResource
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
            'id' => $this->id,
            'especialista_id' => $this->especialista_id,
            'paciente_id' => $this->paciente_id,
            'servicio_id' => $this->servicio_id,
            'atencion_id' => $this->atencion_id,
            'fecha_hospitalizacion' => $this->fecha_hospitalizacion,
            'hora_hospitalizacion' => $this->hora_hospitalizacion,
            'fecha_estimada_qx' => $this->fecha_estimada_qx,
            'apoderado' => $this->apoderado,
            'telefono_apoderado' => $this->telefono_apoderado,
            'observacion' => $this->observacion,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
        return parent::toArray($request);
    }
}
