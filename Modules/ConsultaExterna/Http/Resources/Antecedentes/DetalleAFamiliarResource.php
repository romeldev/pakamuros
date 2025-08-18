<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleAFamiliarResource extends JsonResource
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
            'IdDetalleFamiliar' => $this->IdDetalleFamiliar,
            'IdPacienteAntecedente'   => $this->IdPacienteAntecedente,
            'IdPaciente'         => $this->IdPaciente,
            'IdAtencion'        => $this->IdAtencion,
            'IdEmpleado'   => $this->IdEmpleado,
            'IdTipoAntecedente'     => $this->IdTipoAntecedente,
            'IdTipoFamiliar'        => $this->IdTipoFamiliar,
            'Codigo'        => $this->Codigo,
            'IdDiagnostico'        => $this->IdDiagnostico,
            'Descripcion'        => $this->Descripcion,
            'IdEstado'        => $this->IdEstado,
            'FechaCreacion'        => $this->FechaCreacion,
            'DescripcionFamiliar' => $this->tipoFamiliar ? $this->tipoFamiliar->Descripcion : null,
            'DiagnosticosFamiliares' => DiagnosticoFamiliarResource::collection($this->DiagnosticosFamiliares),
           // 'DescripcionFamiliar' => $this->TipoFamiliar->Descripcion?? null,
             //'DescripcionFamiliar' => new TipoFamiliarResource($this->TipoFamiliar),
           // 'DescripcionFamiliar' => TipoFamiliarResource::collection($this->TipoFamiliar),
        ];
    }
}
