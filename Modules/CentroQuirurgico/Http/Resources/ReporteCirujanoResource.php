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
            'HallazgosQuirurgicos' => $this->HallazgosQuirurgicos,
            'ProcedimientoQuirurgico' => $this->ProcedimientoQuirurgico,
            'IdTipoRecuentoGasa' => $this->IdTipoRecuentoGasa,
            'RecuentoGasasObservacion' => $this->RecuentoGasasObservacion,
            'TieneMuestraQuirurgica' => $this->TieneMuestraQuirurgica,
            'SolicitudPatologica' => $this->SolicitudPatologica,
            'Observaciones' => $this->Observaciones,
            
            'InicioAnestesia' => $this->Programacion->ReporteAnestesiologo->InicioAnestesia,
            'FinAnestesia' => $this->Programacion->ReporteAnestesiologo->FinAnestesia,
            'InicioCirugia' => $this->Programacion->ReporteAnestesiologo->InicioCirugia,
            'FinCirugia' => $this->Programacion->ReporteAnestesiologo->FinCirugia,

            'Cirujanos' => $this->Cirujanos->pluck('ApellidosNombres')->implode(', '),
            'Anestesiologos' => $this->Anestesiologos->pluck('ApellidosNombres')->implode(', '),
            'Enfermeras' => $this->Enfermeras->pluck('ApellidosNombres')->implode(', '),
            'Tecnicos' => $this->Tecnicos->pluck('ApellidosNombres')->implode(', '),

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

        //    'IdDocumento' => $this->Documento->IdDocumento,
         //   'TieneFirmas' => $this->Documento->TieneFirmas,
        ];
    }
}
