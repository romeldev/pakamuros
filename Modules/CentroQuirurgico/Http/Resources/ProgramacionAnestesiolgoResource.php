<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProgramacionAnestesiolgoResource extends JsonResource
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
            'IdProgramacion' => $this->IdProgramacion,
            'IdResponsable' => $this->IdResponsable,
            'IdAtencion' => $this->Atencion->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'FechaProg' => $this->FechaProg,
            'Sala' => $this->Sala->Nombre,
            'Orden' => $this->Orden,
            'Paciente' => $this->Atencion->Paciente->ApellidosNombres,
            'NumeroArchivo' => $this->Atencion->Paciente->NumeroArchivo,
            'NumeroHistoria' => $this->Atencion->Paciente->NumeroHistoria,
            'Edad' => $this->Atencion->EdadText,
            'Especialidad' => $this->Especialidad->Descripcion,
            'TipoAnestesia' => $this->TipoAnestesia->Descripcion,
            //'Cirujanos' => $this->Cirujanos->pluck('ApellidosNombres')->implode(', '),
            'Cirujanos' => $this->reporteCirujano
            ? $this->reporteCirujano->flatMap(function ($reporte) {
                return $reporte->cirujanos->map(function ($cirujano) {
                    return [
                        'ApellidosNombres' => $cirujano->ApellidosNombres,
                        'Rol' => $cirujano->pivot->Rol,
                        'IdEmpleado' => $cirujano->IdEmpleado,
                    ];
                });
            })->values()->toArray()
            : [],
            'Enfermeras' => $this->reporteCirujano
            ? $this->reporteCirujano->flatMap(function ($reporte) {
                return $reporte->enfermeras->map(function ($enfermera) {
                    return [
                        'ApellidosNombres' => $enfermera->ApellidosNombres,
                        'Rol' => $enfermera->pivot->Rol,
                        'IdEmpleado' => $enfermera->IdEmpleado,
                    ];
                });
            })->values()->toArray()
            : [],
            'Tecnicos' => $this->reporteCirujano
            ? $this->reporteCirujano->flatMap(function ($reporte) {
                return $reporte->tecnicos->map(function ($tecnicos) {
                    return [
                        'ApellidosNombres' => $tecnicos->ApellidosNombres,
                        'Rol' => $tecnicos->pivot->Rol,
                        'IdEmpleado' => $tecnicos->IdEmpleado,
                    ];
                });
            })->values()->toArray()
            : [],
            'Anestesiologos' => $this->Anestesiologos->pluck('ApellidosNombres')->implode(', '),
            'Observaciones' => $this->Observaciones,
            'TiempoHoras' => $this->TiempoText,
            'TipoCirugia' => $this->SolicitudSop->TipoCirugia,
            'IdPuntoCarga' => optional($this->Atencion->Recetas->first())->IdPuntoCarga,
             'Estancias' => $this->Atencion->Estancias->pluck('Servicio.Nombre'),
           // 'IdDiagnostico' => $this->ProgramacionDiagnosticos->pluck('IdDiagnostico')->toArray(),
          


     

            'Diagnosticos' => $this->ProgramacionDiagnosticos->map(function ($item): array {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Codigo' => $item->Diagnostico->Codigo,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                ];
            }),
            
     
            'Procedimientos' => $this->ProgramacionProcedimientos->map(function ($item) {
                return [
                    'IdProducto' => $item->IdProducto,
                    'Codigo' => $item->Procedimiento->Codigo,
                    'Nombre' => $item->Procedimiento->Nombre,
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Tipo' => $item->Tipo,
                ];
            }),
            'DiagnosticosCirujanos' => $this->reporteCirujano
            ? $this->reporteCirujano->flatMap(function ($reporte) {
                return $reporte->cirujanoDiagnosticos->map(function ($cirujano) {
                    return [
                        'IdDiagnostico' => $cirujano->IdDiagnostico,
                        'Codigo' => $cirujano->Diagnostico->Codigo,
                        'Descripcion' => $cirujano->Diagnostico->Descripcion,
                       
                    ];
                });
            })->values()->toArray()
            : [],
            'ProcedimientosCirujanos' => $this->reporteCirujano
            ? $this->reporteCirujano->flatMap(function ($reporte) {
                return $reporte->cirujanoProcedimientos->map(function ($cirujano) {
                    return [
                        'IdProducto' => $cirujano->IdProducto,
                    'Codigo' => $cirujano->Procedimiento->Codigo,
                    'Nombre' => $cirujano->Procedimiento->Nombre,
                    'IdDiagnostico' => $cirujano->IdDiagnostico,
                    'Tipo' => $cirujano->Tipo,
                       
                    ];
                });
            })->values()->toArray()
            : [],
            'Fecha_estimada_qx' => $this->SolicitudSop->fecha_estimada_qx,
            'Anestesiologo' => ReporteAnestesiologoResource::collection($this->ReporteAnestesiologo),

        ];
    }
}
