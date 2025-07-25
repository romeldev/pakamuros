<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProgramacionShowResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdSolicitudSop' => $this->IdSolicitudSop,
            'FechaProg' => $this->FechaProg,
            'FechaRegistro' => $this->FechaRegistro,
            'IdEspecialidad' => $this->IdEspecialidad,
            'IdTipoAnestesia' => $this->IdTipoAnestesia,
            'IdSala' => $this->IdSala,
            'Orden' => $this->Orden,
            'TiempoHoras' => $this->TiempoHoras,
            'Observaciones' => $this->Observaciones,
            'idFuenteFinanciamiento' =>  $this->Atencion->idFuenteFinanciamiento,


            'Diagnosticos' => $this->ProgramacionDiagnosticos->map(function($item) {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Codigo' => $item->Diagnostico->Codigo,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                ];
            }),

            'Procedimientos' => $this->ProgramacionProcedimientos->map(function($item) {
                return [
                    'IdProducto' => $item->IdProducto,
                    'Codigo' => $item->Procedimiento->Codigo,
                    'Nombre' => $item->Procedimiento->Nombre,
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Tipo' => $item->Tipo,
                ];
            }),

            'Cirujanos' => $this->ProgramacionProfesionales->where('Tipo', 'cirujano')->map(function($item) {
                return [
                    'IdEmpleado' => $item->IdEmpleado,
                    'ApellidosNombres' => $item->Profesional->ApellidosNombres,
                ];
            })->toArray(),

            'Anestesiologos' => $this->ProgramacionProfesionales->where('Tipo', 'anestesiologo')->map(function($item) {
                return [
                    'IdEmpleado' => $item->IdEmpleado,
                    'ApellidosNombres' => $item->Profesional->ApellidosNombres,
                ];
            })->toArray(),

            'Atencion' => [
                'IdAtencion' => $this->Atencion->IdAtencion,
                'IdCuenta' => $this->Atencion->IdCuenta,
                'ApellidosNombres' => $this->Atencion->Paciente->ApellidosNombres,
                'Edad' => $this->Atencion->EdadText,
                'Sexo' => $this->Atencion->Paciente->Sexo->Descripcion,
                'NumeroHistoria' => $this->Atencion->Paciente->NumeroHistoria,
                'NumeroArchivo' => $this->Atencion->Paciente->NumeroArchivo,
            ],

            'SolicitudSop' => [
                'IdSolicitudSop' => $this->SolicitudSop->id,
                'IdPaciente' => $this->SolicitudSop->paciente_id,
                // 'Paciente' => $this->SolicitudSop->paciente->Fullname,
                //'ServicioOrigen' => $this->SolicitudSop->Servicio->Nombre,
                //'IdCirujano' => $this->SolicitudSop->Especialista->IdEmpleado,
               // 'Cirujano' => $this->SolicitudSop->Especialista->ApellidosNombres,
                'fecha_estimada_qx' => $this->SolicitudSop->fecha_estimada_qx,
            ],

            'Especialidad' => $this->Especialidad->Descripcion,
            'TipoAnestesia' => $this->TipoAnestesia->Descripcion,
            'Sala' => $this->Sala->Nombre,
            'Tiempo' => $this->TiempoText,

            // 'ReporteChequeoPreSop' => $this->ReporteChequeoPreSop,

            // 'ReporteCirujano' => new ReporteCirujanoResource($this->ReporteCirujano),
            // 'ReporteAnestesiologo' => new ReporteAnestesiologoResource($this->ReporteAnestesiologo),
        ];
    }
}
