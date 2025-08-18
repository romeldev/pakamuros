<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleAPatologicoReosurce extends JsonResource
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
            'IdDetallePatologico' => $this->IdDetallePatologico,
            'IdPacienteAntecedente'   => $this->IdPacienteAntecedente,
            'IdPaciente'         => $this->IdPaciente,
            'IdAtencion'        => $this->IdAtencion,
            'IdEmpleado'   => $this->IdEmpleado,
            'IdTipoAntecedente'     => $this->IdTipoAntecedente,
            'IdDiagnostico'        => $this->IdDiagnostico,
            'Descripcion'        => $this->Descripcion,
            'MedicacionActual'        => $this->MedicacionActual,
            'Codigo'        => $this->Codigo,
            'IdNivelImpacto'        => $this->IdNivelImpacto,
            'Documento'        => $this->Documento,
            'IdEstado'        => $this->IdEstado,
            'FechaCreacion'        => $this->FechaCreacion,
            'DiagnosticosPatologicos' => DiagnosticoPatologicoResource::collection($this->DiagnosticosPatologicos),
        ];
    }
}
