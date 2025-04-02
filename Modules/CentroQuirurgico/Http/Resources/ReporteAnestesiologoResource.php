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

        return [
            'IdReporteAnestesiologo' => $this->IdReporteAnestesiologo,
            'IdProgramacion' => $this->IdProgramacion,
            'InicioAnestesia' => $this->InicioAnestesia,
            'FinAnestesia' => $this->FinAnestesia,
            'InicioCirugia' => $this->InicioCirugia,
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
            'Cirujanos' => $this->Cirujanos->pluck('ApellidosNombres')->implode(', '),
            'Anestesiologos' => $this->Anestesiologos->pluck('ApellidosNombres')->implode(', '),
            'Enfermeras' => $this->Enfermeras->pluck('ApellidosNombres')->implode(', '),
            'Tecnicos' => $this->Tecnicos->pluck('ApellidosNombres')->implode(', '),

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
            
     

           // 'especialidad' => $this->Programacion->Especialidad->Nombre ?? 'Sin Especialidad', // 👈 Aquí agregamos la Especialidad
           // 'Programacion' => new ProgramacionResource($this->Programacion),


     
    
          //  'Especialidad' => $this->Programacion->Especialidad->Descripcion,

         //   'IdDocumento' => $this->Documento->IdDocumento,
           // 'TieneFirmas' => $this->Documento->TieneFirmas,
        ];
    }
}
