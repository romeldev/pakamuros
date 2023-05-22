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
        $tratamientos = $this->odontoFactCatTratamientos;
        $dientesIni = $this->dientesIniciales->groupBy('diente_id')->map(function ($item) {
            return new PreProcDienteResource($item);
        });
        $lastTratamiento = $this->lastTratamiento;
        $dientesActuales = (isset($lastTratamiento['condDientes'])) ?
            $lastTratamiento->condDientes->groupBy('diente_id')->map(function ($item) {
                return new PreProcDienteResource($item);
            }) : $dientesIni;
        return [
            'id' => $this->id,
            'cuenta_atencion_id' => $this->cuenta_atencion_id,
            'paciente_id' => $this->paciente_id,
            'paciente_text' => $this->paciente->FullName,
            'edad_text' => $this->edad_text,
            'telefono' => $this->telefono,
            'paciente' => [
                'ApellidosNombres' => $this->paciente->FullName,
                'FechaNacimientoText' => dateFormat($this->paciente->FechaNacimiento, 'Y-m-d'),
                'tipoDocIdentidad' => needle($this->paciente->TipoDocIdentidad)->Descripcion,
                'NroDocumento' => $this->paciente->NroDocumento,
                'Telefono' => $this->paciente->Telefono,
                'Edad' => $this->paciente->Edad,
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
            'dientesActuales' => $dientesActuales,
            'fecha_ultimo_tratamiento' => dateFormat($this->fecha_ultimo_tratamiento),
            'riesgo_caries_ini' => new RiesgoCariesResource($this->riesgoCariesInicial),
            'riesgo_caries_fin' => new  RiesgoCariesResource($this->riesgoCariesFinal),
            'tratamientos' => TratamientoResource::collection($this->tratamientos),
            'factCatTratamientos' => $tratamientos->map(function ($item) {
                return [
                    'factcattratamiento_id' => $item->factcattratamiento_id,
                    'Nombre' => $item->factcattratamiento->Nombre,
                    'Codigo' => $item->factcattratamiento->Codigo,
                    'diagnostico_id' => $item->diagnostico_id,
                    'clasificacion_id' => $item->clasificacion_id,
                    'diagnostico_text' => $item->diagnostico->Descripcion,
                    'CodigoCIE10' => $item->diagnostico->CodigoCIE10,
                ];
            }),
            'diagnosticos' => $this->odontodiagnosticos->map(function ($item) {
                return [
                    'diagnostico_id' => $item->diagnostico_id,
                    'clasificacion_id' => $item->clasificacion_id,
                    'Descripcion' => $item->diagnostico->Descripcion,
                    'CodigoCIE10' => $item->diagnostico->CodigoCIE10,
                ];
            }),
            'observaciones' => $this->observaciones,
            'cariados' => $this->cariados,
            'perdidos' => $this->perdidos,
            'obturados' => $this->obturados,
            'indice_cpod_ceod' => $this->indice_cpod_ceod,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
        return parent::toArray($request);
    }
}
