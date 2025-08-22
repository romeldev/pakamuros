<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CentroQuirurgico\Models\Programacion;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Emergencia\Http\Resources\EstanciaResource;
use Modules\CentroQuirurgico\Models\ReporteAnestesiologo;
use Modules\Emergencia\Http\Resources\EvolucionInfoResource;
use Modules\ArchivoClinico\Http\Resources\AtencionShowResource;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;


class AtencionPCQXResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $ultimaEstancia = $this->Estancias->sortByDesc('Secuencia')->first();

        // $ultimaEstanciaa = $this->ProgramacionCqx->Atencion->Estancias->sortByDesc('Secuencia')->first(),


        $previa = Atencion::obtenerAtencionPreviaConProgramacion($this->IdAtencion);
        if ($previa) {
            $previa->loadMissing([
                'programacionCqx',
                'programacionCqx.programacionDiagnosticos.diagnostico',
                'programacionCqx.programacionProcedimientos.procedimiento',
                'programacionCqx.programacionProfesionales.profesional',
                'programacionCqx.especialidad',
                'programacionCqx.tipoAnestesia',
                'programacionCqx.sala',
            ]);
        }

 
        $programaciones=Programacion::where("IdAtencion",$this->IdAtencion)->get();

        if(count($programaciones)>0){
            $previa=null;
            
        }
        

        return [
            // ATENCION
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'EstanciaIngreso' => $this->ServicioIngreso->Nombre,
            'ServicioEgreso' => $this->ServicioEgreso->Nombre,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'MedicoIngreso' => $this->MedicoIngreso->Empleado->ApellidosNombres,
            'IdEmpleadoMedicoIngreso' => $this->MedicoIngreso->Empleado->IdEmpleado,
            'Edad' => $this->EdadText,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'TipoFinanciamiento' => $this->TipoFinanciamiento->Descripcion,
            'FuenteFinanciamiento' => $this->FuenteFinanciamiento->Descripcion,

            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,
            'IdTipoServicio' => $this->IdTipoServicio,
            'Recibido' =>   $this->EstanciaActual->LlegoAlServicio,
            'EstanciaActual' => new EstanciaResource($this->EstanciaActual),
            'CodigoAsegurado' => $this->DatosAdicionales->SisFiliacion->CodigoAsegurado,



           // 'Recibido' => $ultimaEstancia,


            'IdTipoCondicionAlEstab' => $this->IdTipoCondicionALEstab ?: Paciente::calCondEstab($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion),
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio ?: Paciente::calCondServ($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion, $this->IdServicioIngreso),

            'Diagnosticos' => AtencionDiagnosticoResource::collection($this->AtencionDiagnosticos),
            'RecetasFarm' =>  RecetaFarmResource::collection($this->RecetasFarm), //se agrego
            'Evoluciones' => EvolucionInfoResource::collection($this->Evoluciones)->sortByDesc('IdEvolucion')->values()->toArray(),

            //   'ReporteAnestesiologo' =>  ReporteAnestesiologoResource::collection($this->ReporteAnestesiologo), //se agrego



            // PACIENTE
            'Paciente' => [
                'IdPaciente' => $this->Paciente->IdPaciente,
                'ApellidosNombres' => $this->Paciente->ApellidosNombres,
                'ApellidoPaterno' => $this->Paciente->ApellidoPaterno,
                'ApellidoMaterno' => $this->Paciente->ApellidoMaterno,
                'PrimerNombre' => $this->Paciente->PrimerNombre,
                'SegundoNombre' => $this->Paciente->SegundoNombre,
                'NumeroHistoria' => $this->Paciente->NumeroHistoria,
                'NumeroArchivo' => $this->Paciente->NumeroArchivo,
                'FechaNacimiento' => $this->Paciente->FechaNacimiento ? $this->Paciente->FechaNacimiento->format('Y-m-d') : null,
                'Sexo' => $this->Paciente->Sexo->Descripcion,
                'Telefono' => $this->Paciente->Telefono,
                'edadEscalaTexto' => $this->Paciente->edadEscalaTexto,
            ],
            'ProgramacionCqx' => [

                'IdProgramacion' => $this->ProgramacionCqx->IdProgramacion,
                'Diagnosticos' => $this->ProgramacionCqx->ProgramacionDiagnosticos->map(function ($programacionDiagnostico) {
                    return [
                        'Codigo' => $programacionDiagnostico->Diagnostico->Codigo,
                        'Descripcion' => $programacionDiagnostico->Diagnostico->Descripcion,
                    ];
                }),

                'Procedimientos' => $this->ProgramacionCqx->ProgramacionProcedimientos->map(function ($programacionProcedimiento) {
                    return [
                        'IdProducto' => $programacionProcedimiento->IdProducto,
                        'Codigo' => $programacionProcedimiento->Procedimiento->Codigo,
                        'Nombre' => $programacionProcedimiento->Procedimiento->Nombre,
                        'IdDiagnostico' => $programacionProcedimiento->IdDiagnostico,
                        'Tipo' => $programacionProcedimiento->Tipo,
                    ];
                }),

                'Cirujanos' => $this->ProgramacionCqx->ProgramacionProfesionales->where('Tipo', 'cirujano')->map(function ($item) {
                    return [
                        'IdEmpleado' => $item->IdEmpleado,
                        'ApellidosNombres' => $item->Profesional->ApellidosNombres,
                    ];
                })->toArray(),
                'Anestesiologos' => $this->ProgramacionCqx->ProgramacionProfesionales->where('Tipo', 'anestesiologo')->map(function ($item) {
                    return [
                        'IdEmpleado' => $item->IdEmpleado,
                        'ApellidosNombres' => $item->Profesional->ApellidosNombres,
                    ];
                })->toArray(),
                'Especialidad' => $this->ProgramacionCqx->Especialidad->Descripcion,
                'TipoAnestesia' => $this->ProgramacionCqx->TipoAnestesia->Descripcion,
                'Sala' => $this->ProgramacionCqx->Sala->Nombre,
                'Tiempo' => $this->ProgramacionCqx->TiempoText,
                'Observaciones' => $this->ProgramacionCqx->Observaciones,
               // 'Estancia' => optional($this->ProgramacionCqx->Atencion->Estancias->sortByDesc('Secuencia')->first())->IdEstanciaHospitalaria,



            ],

            'IdEstancia' => optional($this->Estancias->sortByDesc('Secuencia')->first())->IdEstanciaHospitalaria,
         //   'Estancia' => optional($this->Estancias->sortByDesc('Secuencia')->first())->Servicio->Nombre,


            'Programacion' => new ProgramacionShowResource($this->ProgramacionCqx),

            'AtencionPrevia' => $previa ? [
                'IdAtencion' => $previa->IdAtencion,
                'FechaIngreso' => $previa->FechaIngreso,
                'IdTipoServicio' => $previa->IdTipoServicio,
                'TipoServicio' => $previa->IdTipoServicio == 1 ? 'Consulta Externa' : 'Emergencia',
                'ServicioIngreso' => optional($previa->ServicioIngreso)->Nombre,
              
                'ProgramacionCqx' => $previa->programacionCqx ? [
                    'IdProgramacion' => $previa->programacionCqx->IdProgramacion,
                    'IdAtencion' => $previa->programacionCqx->IdAtencion,
                    'Diagnosticos' => $previa->programacionCqx->ProgramacionDiagnosticos->map(function ($programacionDiagnostico) {
                        return [
                            'Codigo' => $programacionDiagnostico->Diagnostico->Codigo,
                            'Descripcion' => $programacionDiagnostico->Diagnostico->Descripcion,
                        ];
                    }),
                    'Procedimientos' => $previa->programacionCqx->ProgramacionProcedimientos->map(function ($programacionProcedimiento) {
                        return [
                            'IdProducto' => $programacionProcedimiento->IdProducto,
                            'Codigo' => $programacionProcedimiento->Procedimiento->Codigo,
                            'Nombre' => $programacionProcedimiento->Procedimiento->Nombre,
                            'IdDiagnostico' => $programacionProcedimiento->IdDiagnostico,
                            'Tipo' => $programacionProcedimiento->Tipo,
                        ];
                    }),

                    'Cirujanos' => $previa->programacionCqx->ProgramacionProfesionales->where('Tipo', 'cirujano')->map(function ($item) {
                        return [
                            'IdEmpleado' => $item->IdEmpleado,
                            'ApellidosNombres' => $item->Profesional->ApellidosNombres,
                        ];
                    })->toArray(),
                    'Anestesiologos' => $previa->programacionCqx->ProgramacionProfesionales->where('Tipo', 'anestesiologo')->map(function ($item) {
                        return [
                            'IdEmpleado' => $item->IdEmpleado,
                            'ApellidosNombres' => $item->Profesional->ApellidosNombres,
                        ];
                    })->toArray(),
                    'Especialidad' => optional($previa->programacionCqx->Especialidad)->Descripcion,
                    'TipoAnestesia' => optional($previa->programacionCqx->TipoAnestesia)->Descripcion,
                    'Sala' => optional($previa->programacionCqx->Sala)->Nombre,
                    'Tiempo' => $previa->programacionCqx->TiempoText,
                    'Observaciones' => $previa->programacionCqx->Observaciones,
                     'Estancia' => optional($this->ProgramacionCqx->Atencion->Estancias->sortByDesc('Secuencia')->first())->Servicio->Nombre,
                  


                ] : null,
            ] : null,


        ];
    }
}
