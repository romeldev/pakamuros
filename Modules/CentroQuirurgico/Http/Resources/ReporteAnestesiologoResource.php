<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReporteAnestesiologoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $ultimaEstancia = $this->Programacion->Atencion->Estancias->sortByDesc('Secuencia')->first();


        return [
            'IdReporteAnestesiologo' => $this->IdReporteAnestesiologo,
            'IdProgramacion' => $this->IdProgramacion,
            'IdNota' => $this->IdNota,
             'IdAtencion' =>  $this->Programacion->IdAtencion,
             'idFuenteFinanciamiento' =>  $this->Programacion->Atencion->idFuenteFinanciamiento,
           // 'IdNota' => $this->NotasQuirurgicas->IdNota,
           // 'IdNota' => $this->NotasQuirurgicas->pluck('IdNota'),
            'InicioAnestesia' => $this->InicioAnestesia,
            'FinAnestesia' => $this->FinAnestesia,
            'InicioCirugia' => $this->InicioCirugia,
            'idFuenteFinanciamiento' =>  $this->Programacion->Atencion->idFuenteFinanciamiento,
            'FinCirugia' => $this->FinCirugia,
            'UltimoAnestEnSala' => $this->UltimoAnestEnSala,
            'IdUltimoAnestesiologo' => $this->IdUltimoAnestesiologo,
            'IdTipoAnestesiaAplicada' => $this->IdTipoAnestesiaAplicada,
            'OtraAnestesiaAplicada' => $this->OtraAnestesiaAplicada,
            'Induccion' => $this->Induccion,
            'Mantenimiento' => $this->Mantenimiento,
            'RecuperacionPostAnestesica' => $this->RecuperacionPostAnestesica,
            'CondicionAbandonarSop' => $this->CondicionAbandonarSop,
            'Indicaciones' => $this->Indicaciones,
            'IdDestinoPaciente' => $this->IdDestinoPaciente,
            'IdServicioDestino' => $this->IdServicioDestino,
            'OtroDestinoPaciente' => $this->OtroDestinoPaciente,
            'Grafica' => $this->Grafica,
            'Balance' => $this->Balance,
            'TratamientoSOP' => $this->TratamientoSOP,
            'ComplicacionesSOP' => $this->ComplicacionesSOP,
            'FechaApertura'=> $this->FechaApertura,
            'Estado' => $this->Estado == 0 ? 'Abierto' : 'Cerrado' ,

           // 'Estado'=> $this->Estado,
            // 'Cirujanos' => $this->Cirujanos->map(function ($cirujano) {
            //     return [
            //         'ApellidosNombres' => $cirujano->ApellidosNombres,
            //         // 'Rol' => $anestesio->Rol ?? 'Cirujano',  // Agregar Rol si es necesario
            //     ];
            // })->toArray(),
            'Cirujanos' => $this->programacion && $this->programacion->reporteCirujano
            ? $this->programacion->reporteCirujano->flatMap(function ($reporte) {
                return $reporte->cirujanos->map(function ($cirujano) {
                    return [
                        'ApellidosNombres' => $cirujano->ApellidosNombres,
                        'Rol' => $cirujano->pivot->Rol,
                        'IdEmpleado' => $cirujano->IdEmpleado,
                    ];
                });
            })->values()->toArray()
            : [],
            'Enfermeras' => $this->programacion && $this->programacion->reporteCirujano
            ? $this->programacion->reporteCirujano->flatMap(function ($reporte) {
                return $reporte->enfermeras->map(function ($enfermera) {
                    return [
                        'ApellidosNombres' => $enfermera->ApellidosNombres,
                        'Rol' => $enfermera->pivot->Rol,
                        'IdEmpleado' => $enfermera->IdEmpleado,
                    ];
                });
            })->values()->toArray()
            : [],
            'Tecnicos' => $this->programacion && $this->programacion->reporteCirujano
            ? $this->programacion->reporteCirujano->flatMap(function ($reporte) {
                return $reporte->tecnicos->map(function ($tecnico) {
                    return [
                        'ApellidosNombres' => $tecnico->ApellidosNombres,
                        'Rol' => $tecnico->pivot->Rol,
                        'IdEmpleado' => $tecnico->IdEmpleado,
                    ];
                });
            })->values()->toArray()
            : [],
            
            'Anestesiologos' => $this->Anestesiologos->map(function ($anestesio) {
                return [
                    'ApellidosNombres' => $anestesio->ApellidosNombres,
                    'Rol' => $anestesio->pivot->Rol,  // Accediendo al campo 'Rol' desde el pivote
                        // 'Enfermeras' => $this->Enfermeras->map(function($enfermero) {
            //     return [
            //         'ApellidoPaterno' => $enfermero->ApellidoPaterno,
            //         //'Rol' => $tecnico->Rol ?? 'tecnico',  // Agregar rol si lo deseas
            //     ];
            // })->toArray(),
            // 'Tecnicos' => $this->Tecnicos->map(function($tecnico) {
            //     return [
            //         'ApellidoPaterno' => $tecnico->ApellidoPaterno,
            //         //'Rol' => $tecnico->Rol ?? 'tecnico',  // Agregar rol si lo deseas
            //     ];
            // })->toArray(),      'IdEmpleado' => $anestesio-> IdEmpleado, 
                ];
            })->toArray(),
  
            'Especialidad' => $this->Programacion->Especialidad->Descripcion?? null,
            'Estancias' => $this->Programacion->Atencion->Estancias->map(function($estancia) {
                return [
                    'IdEstancia' => $estancia->IdEstanciaHospitalaria,
                    'Servicio' => $estancia->Servicio->Nombre,
                ];
            }),
            'Diagnosticos' => $this->AnestesiologoDiagnosticos->map(function ($item) {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Codigo' => $item->Diagnostico->Codigo,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                ];
            }),
            'Procedimientos' => $this->AnestesiologoProcedimientos->map(function($item) {
                return [
                    'IdProducto' => $item->IdProducto,
                    'Codigo' => $item->Procedimiento->Codigo,
                    'Nombre' => $item->Procedimiento->Nombre,
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Tipo' => $item->Tipo,
                ];
            }),
            'DiagnosticosProgramacion' => $this->Programacion->ProgramacionDiagnosticos->map(function ($programacionDiagnostico) {
                return [
                    'Codigo' => $programacionDiagnostico->Diagnostico->Codigo,
                    'Descripcion' => $programacionDiagnostico->Diagnostico->Descripcion, 
                ];
            }),
            'ProcedimientosProgramacion' => $this->Programacion->ProgramacionProcedimientos->map(function ($programacionProcedimiento) {
                return [
                    'IdProducto' => $programacionProcedimiento->IdProducto,
                    'Codigo' => $programacionProcedimiento->Procedimiento->Codigo,
                    'Nombre' => $programacionProcedimiento->Procedimiento->Nombre,
                    'IdDiagnostico' => $programacionProcedimiento->IdDiagnostico,
                    'Tipo' => $programacionProcedimiento->Tipo,
                ];
            }),
            'DiagnosticosCirujanos'=> $this->programacion && $this->programacion->reporteCirujano
            ? $this->programacion->reporteCirujano->flatMap(function ($reporte) {
                return $reporte->cirujanoDiagnosticos->map(function ($cirujano) {
                    return [
                        'IdDiagnostico' => $cirujano->IdDiagnostico,
                        'Codigo' => $cirujano->Diagnostico->Codigo,
                        'Descripcion' => $cirujano->Diagnostico->Descripcion,
                       
                    ];
                });
            })->values()->toArray()
            : [], 
            'ProcedimientosCirujanos'=> $this->programacion && $this->programacion->reporteCirujano
            ? $this->programacion->reporteCirujano->flatMap(function ($reporte) {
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

     
            
  
            'Programacion' => new ProgramacionShowResource($this->Programacion),

            

         //   'IdDocumento' => $this->Documento->IdDocumento,
           // 'TieneFirmas' => $this->Documento->TieneFirmas,
        ];
    }
}
