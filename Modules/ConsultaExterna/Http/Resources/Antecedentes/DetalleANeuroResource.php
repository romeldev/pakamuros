<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleANeuroResource extends JsonResource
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
            'IdDetalleNeuro' => $this->IdDetalleNeuro,
            'IdPacienteAntecedente'   => $this->IdPacienteAntecedente,
            'IdPaciente'         => $this->IdPaciente,
            'IdAtencion'        => $this->IdAtencion,
            'IdEmpleado'   => $this->IdEmpleado,
            'IdTipoAntecedente'     => $this->IdTipoAntecedente,
            'Codigo'        => $this->Codigo,
            'IdDiagnostico'        => $this->IdDiagnostico,
            'Descripcion'        => $this->Descripcion,
            'MedicacionActual'        => $this->MedicacionActual,
            'IdNivelImpacto'        => $this->IdNivelImpacto,
            'Documento'        => $this->Documento,
            'IdEstado'        => $this->IdEstado,
            'FechaCreacion'        => $this->FechaCreacion,
            'DiagnosticosNeuro' => DiagnosticoPatologicoResource::collection($this->DiagnosticosNeuro),
        ];
    }
}
