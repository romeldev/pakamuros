<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BothInterconsultaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $temp = [];
        if ($this->AtencionInterconsultas->count() > 0) {
            $temp = $this->AtencionInterconsultas;
        } else {
            //DEPRECATED
            $temp = $this->SolicitudesEspecialidades;
        }
        $temp2 = [];
        foreach ($temp as $key => $value) {
            $old = $value->IdSolicitudEspecialidad > 0;
            $diagnosticos = $this->diagnosticos($value);
            $temp2[] = [
                'IdSolicitudEspecialidad'   => $value->IdSolicitudEspecialidad, //deprecated
                'IdAtencion'                => $value->IdAtencion,
                'IdEvolucion'               => $value->IdEvolucion, // new
                'IdEspecialidad'            => $value->IdEspecialidad ?? $value->IdEspecialidadSolicitada,
                'EspecialidadSolicitada'    => $old ? ($value->Especialidad->Nombre ?? '---') : $value->EspecialidadSolicitada->Nombre,
                'IdDiagnostico'             => $value->IdDiagnostico,
                'IdEstado'                  => $value->IdEstado ?? $value->Estado,
                'EstadoItem'                => $value->EstadoItem,
                'MotivoInterconsulta'       => $old ? $value->motivo : $value->MotivoInterconsulta->Descripcion,
                'Resumen'                   => !$old ? $value->Resumen : null,
                'Diagnostico'               => implode(', ', array_unique(array_column($diagnosticos, 'Diagnostico'))),
                'Diagnosticos'              => $diagnosticos,
            ];
        }
        return $temp2;
    }

    private function diagnosticos($interconsulta): array
    {
        $old = $interconsulta->IdSolicitudEspecialidad > 0;
        return $old ? [(object)[
            "IdDiagnostico" => $interconsulta->IdDiagnostico,
            "CodigoDiagnostico" => $interconsulta->Diagnostico->Codigo,
            "Diagnostico" => $interconsulta->Diagnostico->Descripcion,
            "Tipo" => null
        ]] : $interconsulta->InterconsultaDiagnosticos->map(function ($interconsultaDiagnostico) {
            return [
                "IdDiagnostico" => $interconsultaDiagnostico->IdDiagnostico,
                "CodigoDiagnostico" => $interconsultaDiagnostico->Diagnostico->Codigo,
                "Diagnostico" => $interconsultaDiagnostico->Diagnostico->Descripcion,
                "Tipo" => $interconsultaDiagnostico->Tipo
            ];
        })->toArray();
    }
}
