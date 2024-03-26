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
            'TiempoHoras' => $this->TiempoHoras,
            'Observaciones' => $this->Observaciones,

            'Diagnosticos' => $this->ProgramacionDiagnosticos->map(function($item) {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                ];
            }),

            'Procedimientos' => $this->ProgramacionProcedimientos->map(function($item) {
                return [
                    'IdProducto' => $item->IdProducto,
                    'Nombre' => $item->Procedimiento->Nombre,
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Tipo' => $item->Tipo,
                ];
            }),

            'Cirujanos' => $this->ProgramacionProfesionales->where('Tipo', 'cirujano')->map(function($item) {
                return [
                    'IdEmpleado' => $item->IdEmpleado,
                    'Nombre' => $item->Profesional->ApellidosNombres,
                ];
            }),

            'Anestesiologos' => $this->ProgramacionProfesionales->where('Tipo', 'anestesiologo')->map(function($item) {
                return [
                    'IdEmpleado' => $item->IdEmpleado,
                    'Nombre' => $item->Profesional->ApellidosNombres,
                ];
            }),
        ];
    }
}
