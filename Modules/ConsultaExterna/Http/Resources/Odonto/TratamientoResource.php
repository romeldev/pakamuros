<?php

namespace Modules\ConsultaExterna\Http\Resources\Odonto;

use Illuminate\Http\Resources\Json\JsonResource;

class TratamientoResource extends JsonResource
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
        return [
            'id' => $this->id,
            'edad' => $this->edad,
            'tipo_edad_id' => $this->tipo_edad_id,
            'peso' => $this->peso,
            'talla' => $this->talla,
            'temperatura' => $this->temperatura,
            'presion_arterial' => $this->presion_arterial,
            'evaluacion_id' => $this->evaluacion_id,
            'plan_tratamiento_id' => $this->plan_tratamiento_id,
            'motivo_atencion' => $this->motivo_atencion,
            'diagnotico_id' => $this->diagnotico_id,
            'especialista_id' => $this->especialista_id,
            'especialista' => $this->especialista,
            'especialista_text' => $this->especialista->FullName,
            'diagnosticos' => $this->odontodiagnosticos->map(function ($item) {
                return [
                    'diagnostico_id' => $item->diagnostico_id,
                    'clasificacion_id' => $item->clasificacion_id,
                    'Descripcion' => $item->diagnostico->Descripcion,
                    'CodigoCIE10' => $item->diagnostico->CodigoCIE10,
                ];
            }),
            //'diagnosticos_text' => $this->diagnosticos->implode('Descripcion', ', '),
            //IMPLDODE DIAGNOSTICOS WITH DESCRIPTION AND CODIGOCIE10
            'diagnosticos_text' => $this->odontodiagnosticos->map(function ($item) {
                return $item->diagnostico->Descripcion . ' (' . $item->diagnostico->CodigoCIE10 . ')';
            })->implode(', '),
            'factCatTratamientos' => $tratamientos->map(function ($item) {
                return [
                    'factcattratamiento_id' => $item->factcattratamiento_id,
                    'diagnostico_id' => $item->diagnostico_id,
                    'Nombre' => $item->factcattratamiento->Nombre,
                    'Codigo' => $item->factcattratamiento->Codigo,
                ];
            }),
            'tratamientos_text' => $tratamientos->map(function ($item) {
                return $item->factcattratamiento->Nombre . ' (' . $item->factcattratamiento->Codigo . ')';
            })->implode(', '),
            'fecha' => $this->created_at->format('d-m-Y'),
        ];
        return parent::toArray($request);
    }
}
