<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;

class AtencionProcedimientoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
                // Obtener el IdPaciente de la atención actual
        $idPaciente = $this->atencion->IdPaciente;
        
        // Buscar otra atención del mismo paciente con el mismo diagnóstico
        $otroProcedimiento = AtencionProcedimiento::with('atencion')
            ->whereHas('atencion', function($query) use ($idPaciente) {
                $query->where('IdPaciente', $idPaciente);
            })
            ->where('IdDiagnostico', $this->IdDiagnostico)
            ->where('IdAtencion', '!=', $this->IdAtencion)
            ->orderByDesc('FechaRegistro') // Ordenar por el más reciente
            ->first(); // Obtener el primer registro (modelo) // Excluir la atención actual
            // ->latest() // Obtener el más reciente (puedes cambiar el criterio)
            // ->first();
        return [
            'IdAtencionProcedimiento' => $this->IdAtencionProcedimiento,
            'IdAtencion' => $this->IdAtencion,
            'IdProducto' => $this->IdProducto,
            'IdDiagnostico' => $this->IdDiagnostico,
            'CantidadSolicitada' => $this->CantidadSolicitada,
            'CantidadEjecutada' => $this->CantidadEjecutada,
            'Observacion' => $this->Observacion,
            'IdResponsable' => $this->IdResponsable,
            'FechaRegistro' => $this->FechaRegistro,
            'IdEvolucion' => $this->IdEvolucion,
            'Resultado'=>$this->Resultado,
            
            'CodigoProducto' => $this->Producto->Codigo,
            'CodigoHis' => $this->Producto->CodigoHis,
            'NombreProducto' => $this->Producto->Nombre,
            

            'CodigoDx' => $this->Diagnostico->Codigo,
            'DescripcionDx' => $this->Diagnostico->Descripcion,
            'IdSubclasificacionDx' => $this->IdSubclasificacionDx,
            'SubClasificacionDx' => $this->SubClasificacionDx->Descripcion,

            'IdHisLab' => $this->IdHisLab,
            'IdHisLab2' => $this->IdHisLab2,
            'IdHisLab3' => $this->IdHisLab3,

            'HisLab' => $this->IdHisLab ? $this->HisLab : null,
            'HisLab2' => $this->IdHisLab2 ? $this->HisLab2 : null,
            'HisLab3' => $this->IdHisLab3 ? $this->HisLab3 : null,

            'LabNumeric' => $this->getValorNumeric(1),
            'Lab2Numeric' => $this->getValorNumeric(2),
            'Lab3Numeric' => $this->getValorNumeric(3),

            'NuevaCantidadSoli' => $otroProcedimiento ? $otroProcedimiento->CantidadSolicitada : $this->CantidadSolicitada,
            'NuevaCantidadEje' => $otroProcedimiento ? $otroProcedimiento->CantidadEjecutada : $this->CantidadEjecutada,
        ];
    }

    private function getValorNumeric($num){
        $array = explode(';', $this->ValorNumericoLabs);
        return $array[$num-1] ?? null;
    }
}
