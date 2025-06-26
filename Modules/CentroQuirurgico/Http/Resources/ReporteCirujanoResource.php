<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReporteCirujanoResource extends JsonResource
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
            'IdReporteCirujano' => $this->IdReporteCirujano,
            'IdProgramacion' => $this->IdProgramacion,
            'IdAtencion' =>  $this->Programacion->IdAtencion,
            'HallazgosQuirurgicos' => $this->HallazgosQuirurgicos,
            'ProcedimientoQuirurgico' => $this->ProcedimientoQuirurgico,
            'IdTipoRecuentoGasa' => $this->IdTipoRecuentoGasa,
            'RecuentoGasasObservacion' => $this->RecuentoGasasObservacion,
            'TieneMuestraQuirurgica' => $this->TieneMuestraQuirurgica,
            'SolicitudPatologica' => $this->SolicitudPatologica,
            'Observaciones' => $this->Observaciones,
            'FechaApertura'=> $this->FechaApertura,
              'InicioCirugia' => $this->InicioCirugia,
            'FinCirugia' => $this->FinCirugia,
            'Estado' => $this->Estado == 0 ? 'Abierto' : 'Cerrado' ,
            
            // 'InicioAnestesia' => $this->Programacion->ReporteAnestesiologo->InicioAnestesia,
            // 'FinAnestesia' => $this->Programacion->ReporteAnestesiologo->FinAnestesia,
            // 'InicioCirugia' => $this->Programacion->ReporteAnestesiologo->InicioCirugia,
            // 'FinCirugia' => $this->Programacion->ReporteAnestesiologo->FinCirugia,

            // 'Cirujanos' => $this->Cirujanos->pluck('ApellidosNombres')->implode(', '),
            'Cirujanos' => $this->Cirujanos->map(function ($cirujano) {
                return [
                    'ApellidosNombres' => $cirujano->ApellidosNombres,
                    'Rol' => $cirujano->pivot->Rol,  // Accediendo al campo 'Rol' desde el pivote
                    'IdEmpleado' => $cirujano-> IdEmpleado, 
                    'IdCirujanoProfesional' => $cirujano->pivot->IdCirujanoProfesional,
                ];
            })->toArray(),
            'Enfermeras' => $this->Enfermeras->map(function ($enfermera) {
                return [
                    //'ApellidoPaterno' => $enfermera->ApellidoPaterno,
                    'ApellidosNombres' => $enfermera->ApellidosNombres,
                    'Rol' => $enfermera->pivot->Rol,  // Accediendo al campo 'Rol' desde el pivote
                    'IdEmpleado' => $enfermera-> IdEmpleado, 
                    'IdCirujanoProfesional' => $enfermera->pivot->IdCirujanoProfesional,
                ];
            })->toArray(),
            'Tecnicos' => $this->Tecnicos->map(function ($tecnico) {
                return [
                   // 'ApellidoPaterno' => $tecnico->ApellidoPaterno,
                    'ApellidosNombres' => $tecnico->ApellidosNombres,
                    'Rol' => $tecnico->pivot->Rol,  // Accediendo al campo 'Rol' desde el pivote
                    'IdEmpleado' => $tecnico-> IdEmpleado, 

                ];
            })->toArray(),

            // 'Anestesiologos' => $this->AnestesiologosReporte->map(function ($anestesio) {
            //     return [
            //         'ApellidosNombres' => $anestesio->ApellidosNombres,
            //         'Rol' => $anestesio->pivot->Rol,  // Accediendo al campo 'Rol' desde el pivote
            //         'IdEmpleado' => $anestesio-> IdEmpleado, 
            //     ];
            // })->toArray(),
            'Anestesiologos' => $this->programacion && $this->programacion->reporteAnestesiologo
                ? $this->programacion->reporteAnestesiologo->flatMap(function ($reporte) {
                    return $reporte->anestesiologos->map(function ($anestesio) {
                        return [
                            'ApellidosNombres' => $anestesio->ApellidosNombres,
                            'Rol' => $anestesio->pivot->Rol,
                            'IdEmpleado' => $anestesio->IdEmpleado,
                        ];
                    });
                })->values()->toArray()
                : [],

        
            //'Anestesiologos' => $this->Anestesiologos->pluck('ApellidosNombres')->implode(', '),
         //   'Enfermeras' => $this->Enfermeras->pluck('ApellidosNombres')->implode(', '),
           // 'Tecnicos' => $this->Tecnicos->pluck('ApellidosNombres')->implode(', '),

            'Diagnosticos' => $this->ReporteCirujanoDiagnosticos->map(function($item) {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Codigo' => $item->Diagnostico->Codigo,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                ];
            })->toArray(),

            'Procedimientos' => $this->ReporteCirujanoProcedimientos->map(function($item) {
                return [
                    'IdProducto' => $item->IdProducto,
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Tipo' => $item->Tipo,
                    'Codigo' => $item->Procedimiento->Codigo,
                    'Nombre' => $item->Procedimiento->Nombre,
                ];
            })->toArray(),

            'Drenajes' => $this->ReporteCirujanoDrenajes->map(function($item){
                return [
                    'IdTipoDrenaje' => $item->IdTipoDrenaje,
                    'Descripcion' => $item->Drenaje->Descripcion,
                    'Cantidad' => $item->Cantidad,
                    'Observacion' => $item->Observacion,
                ];
            }),
            
            'DiagnosticosAnestesiologos'=> $this->programacion && $this->programacion->reporteAnestesiologo
            ? $this->programacion->reporteAnestesiologo->flatMap(function ($reporte) {
                return $reporte->anestesiologoDiagnosticos->map(function ($cirujano) {
                    return [
                        'IdDiagnostico' => $cirujano->IdDiagnostico,
                        'Codigo' => $cirujano->Diagnostico->Codigo,
                        'Descripcion' => $cirujano->Diagnostico->Descripcion,
                       
                    ];
                });
            })->values()->toArray()
            : [], 
            'ProcedimientosAnestesiologos'=> $this->programacion && $this->programacion->reporteAnestesiologo
            ? $this->programacion->reporteAnestesiologo->flatMap(function ($reporte) {
                return $reporte->anestesiologoProcedimientos->map(function ($cirujano) {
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

        //    'IdDocumento' => $this->Documento->IdDocumento,
         //   'TieneFirmas' => $this->Documento->TieneFirmas,
        ];
    }
}
