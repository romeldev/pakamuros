<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleQuirurgicoResource extends JsonResource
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
            'IdDetalleQuirurgico' => $this->IdDetalleQuirurgico,
            'IdPacienteAntecedente'   => $this->IdPacienteAntecedente,
            'IdPaciente'         => $this->IdPaciente,
            'IdAtencion'        => $this->IdAtencion,
            'IdEmpleado'   => $this->IdEmpleado,
            'IdTipoAntecedente'     => $this->IdTipoAntecedente,
            'Codigo'        => $this->Codigo,
            'IdProducto'        => $this->IdProducto,
            'IdDiagnostico'        => $this->IdDiagnostico,
            'Tipo'        => $this->Tipo,
            'Descripcion'        => $this->Descripcion,
            'IdNivelImpacto'        => $this->IdNivelImpacto,
            'Documento'        => $this->Documento,
            'IdEstado'        => $this->IdEstado,
            'FechaCreacion'        => $this->FechaCreacion,

            'DiagnosticosQuirurgicos' => DiagnosticoQuirurgicoResource::collection($this->DiagnosticosQuirurgicos),
            'ProcedimientosQuirurgicos' => ProcedimientoQuirurgicoResource::collection($this->ProcedimientosQuirurgicos),
        ];
    }
}
