<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProgramacionCirujanoResource extends JsonResource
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
            'Cirujanos' => $this->Cirujanos->pluck('ApellidosNombres')->implode(', '),
            //   'Anestesiologos' => $this->Anestesiologos->pluck('ApellidosNombres')->implode(', '),
            'Anestesiologos' => $this->reporteAnestesiologo
                ? $this->reporteAnestesiologo->flatMap(function ($reporte) {
                    return $reporte->anestesiologos->map(function ($anestesio) {
                        return [
                            'ApellidosNombres' => $anestesio->ApellidosNombres,
                            'Rol' => $anestesio->pivot->Rol,
                            'IdEmpleado' => $anestesio->IdEmpleado,
                        ];
                    });
                })->values()->toArray()
                : [],
            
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
            'Fecha_estimada_qx' => $this->SolicitudSop->fecha_estimada_qx,
            'Cirujano' => ReporteCirujanoResource::collection($this->ReporteCirujano),

        ];
    }
}
