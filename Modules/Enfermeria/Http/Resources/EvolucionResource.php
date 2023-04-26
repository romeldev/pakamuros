<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvolucionResource extends JsonResource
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
            'IdEvolucion' => $this->IdEvolucion,
            'IdAtencion' => $this->IdAtencion,
            'IdEmpleado' => $this->IdEmpleado,
            'Fecha' => $this->Fecha,
            'Subjetivo' => $this->Subjetivo,
            'Objetivo' => $this->Objetivo,
            'Evaluacion' => $this->Evaluacion,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,

            'Servicio' => $this->Estancia->Servicio->Nombre,
            'Empleado' => $this->Empleado->ApellidosNombres,

            'Diagnosticos' => $this->Diagnosticos->map(function($diagnostico) {
                return [
                    'IdDiagnostico' => $diagnostico->IdDiagnostico,
                    'Diagnostico' => $diagnostico->Nombre,
                    'Clase' => $diagnostico->NandaClase->Nombre,
                    'Dominio' => $diagnostico->NandaClase->NandaDominio->Nombre,
                ];
            }),

            'Resultados' => $this->Resultados->map(function($resultado) {
                return [
                    'IdResultado' => $resultado->IdResultado,
                    'Resultado' => $resultado->Nombre,
                    'Clase' => $resultado->NocClase->Nombre,
                    'Dominio' => $resultado->NocClase->NocDominio->Nombre,
                ];
            }),

            'Intervenciones' => $this->Intervenciones->map(function($intervencion) {
                return [
                    'IdIntervencion' => $intervencion->IdIntervencion,
                    'Resultado' => $intervencion->Nombre,
                    'Clase' => $intervencion->NicClase->Nombre,
                    'Campo' => $intervencion->NicClase->NicCampo->Nombre,
                ];
            }),
        ];
    }
}
