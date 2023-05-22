<?php

namespace Modules\ConsultaExterna\Http\Resources\Odonto;

use Illuminate\Http\Resources\Json\JsonResource;

class EvaluacionResource extends JsonResource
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
            'cuenta_atencion_id' => $this->cuenta_atencion_id,
            'paciente_id' => $this->paciente_id,
            'paciente_text' => $this->paciente->FullName,
            'edad_text' => $this->edad_text,
            'paciente_hc' => $this->paciente_hc,
            'etapa_vida_id' => $this->etapa_vida_id,
            'etapa_vida_text' => $this->etapaVida->nombre,
            'fecha_estimada_parto' => $this->fecha_estimada_parto,
            'cpn' => $this->cpn,
            'edad_gestacional' => $this->edad_gestacional,
            'especialista_id' => $this->especialista_id,
            'especialista' => $this->especialista,
            'especialista_text' => $this->especialista->FullName,
            'fecha_ultimo_tratamiento' => dateFormat($this->fecha_ultimo_tratamiento),
            'lastTratamiento' => $this->lastTratamiento,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
        return parent::toArray($request);
    }
}
