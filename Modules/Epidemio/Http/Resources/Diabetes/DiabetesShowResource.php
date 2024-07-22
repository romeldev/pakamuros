<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;

use Illuminate\Http\Resources\Json\JsonResource;

class DiabetesShowResource extends JsonResource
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
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'Seguimiento' => SeguimientoShowResource::make($this),
            'Captacion' => CaptacionShowResource::make($this->Captacion),
            'Laboratorio' => LaboratorioShowResource::make($this->Laboratorio),
            'Comorbilidad' => ComorbilidadShowResource::make($this->Comorbilidad),
            'Complicacion' => ComplicacionShowResource::make($this->Complicacion),
            'Tratamiento' => TratamientoShowResource::make($this->Tratamiento),
            'DatosAdicionales' => DatosAdicionalesShowResource::make($this->DatosAdicionales),
        ];
    }
}
