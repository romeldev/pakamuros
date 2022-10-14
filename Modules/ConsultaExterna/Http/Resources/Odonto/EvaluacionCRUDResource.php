<?php

namespace Modules\ConsultaExterna\Http\Resources\Odonto;

use Illuminate\Http\Resources\Json\JsonResource;

class EvaluacionCRUDResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $dientesIni = $this->dientesIniciales->groupBy('diente_id')->map(function ($item) {
            return new PreProcDienteResource($item);
        });
        $lastTratamiento = $this->lastTratamiento;
        $dientesActuales = (isset($lastTratamiento['condDientesActuales'])) ?
        $lastTratamiento->condDientesActuales->groupBy('diente_id')->map(function ($item) {
            return new PreProcDienteResource($item);
        }) : $dientesIni;
        return [
            'id' => $this->id,
            'atencion_id' => $this->atencion_id,
            'paciente_id' => $this->paciente_id,
            'paciente_text' => $this->paciente->FullName,
            'edad_text' => $this->edad_text,
            'paciente' => [
                'ApellidosNombres' => $this->paciente->FullName,
                'FechaNacimientoText' => dateFormat($this->paciente->FechaNacimiento, 'Y-m-d'),
                'tipoDocIdentidad' => needle($this->paciente->TipoDocIdentidad)->Descripcion,
                'NroDocumento' => $this->paciente->NroDocumento,
                'Telefono' => $this->paciente->Telefono,
            ],
            'paciente_hc' => $this->paciente_hc,
            'etapa_vida_id' => $this->etapa_vida_id,
            'etapa_vida_text' => $this->etapaVida->nombre,
            'fecha_estimada_parto' => $this->fecha_estimada_parto,
            'cpn' => $this->cpn,
            'edad_gestacional' => $this->edad_gestacional,
            'especialista_id' => $this->especialista_id,
            'especialista' => $this->especialista,
            'especialista_text' => $this->especialista->FullName,
            'dientesIniciales' => $dientesIni,
            'dientesActuales' => isset() $this->dientesIniciales->groupBy('diente_id')->map(function ($item) {
                return new PreProcDienteResource($item);
            }),
            'fecha_ultimo_tratamiento' => dateFormat($this->fecha_ultimo_tratamiento),
            'riesgo_caries_ini' => new RiesgoCariesResource($this->riesgoCariesInicial),
            'riesgo_caries_fin' => new  RiesgoCariesResource($this->riesgoCariesFinal),
            'lastTratamiento' => $this->lastTratamiento,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
        return parent::toArray($request);
    }
}
