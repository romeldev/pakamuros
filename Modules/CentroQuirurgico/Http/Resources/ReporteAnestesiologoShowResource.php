<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReporteAnestesiologoShowResource extends JsonResource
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
            'IdReporteAc' => $this->IdReporteAc,
            'IdProgramacion' => $this->IdProgramacion,
            'IdSolicitudSop' => $this->IdSolicitudSop,

            'FechaInicioAnestesia' => $this->FechaInicioAnestesia,
            'FechaFinAnestesia' => $this->FechaFinAnestesia,
            'FechaInicioCirugia' => $this->FechaInicioCirugia,
            'FechaFinCirugia' => $this->FechaFinCirugia,

            'UltimoAnestEnSala' => $this->UltimoAnestEnSala,
            'IdUltimoAnestesiologo' => $this->IdUltimoAnestesiologo,
            'IdTipoAnestesiaAplicada' => $this->IdTipoAnestesiaAplicada,
            'OtraAnestesiaAplicada' => $this->OtraAnestesiaAplicada,
            'Grafica' => $this->Grafica,
            'Balance' => $this->Balance,
            'IdTipoRecuentoGasa' => $this->IdTipoRecuentoGasa,
            'RecuentoGasasObservacion' => $this->RecuentoGasasObservacion,
            'NroDrenajeTabular' => $this->NroDrenajeTabular,
            'OtrosDrenajes' => $this->OtrosDrenajes,
            'Induccion' => $this->Induccion,
            'Mantenimiento' => $this->Mantenimiento,
            'RecuperacionPostAnestesica' => $this->RecuperacionPostAnestesica,
            'CondicionAbandonarSop' => $this->CondicionAbandonarSop,
            'Indicaciones' => $this->Indicaciones,
            'IdDestinoPaciente' => $this->IdDestinoPaciente,
            'IdServicioDestino' => $this->IdServicioDestino,
            'OtroDestinoPaciente' => $this->OtroDestinoPaciente,

            'DiagnosticosPreSop' => $this->ReporteDiagnosticos->where('Contexto', 'pre-sop')->map(function($item) {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Codigo' => $item->Diagnostico->Codigo,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                ];
            })->toArray(),

            'CirugiasPropuestas' => $this->ReporteCirugias->where('Contexto', 'propuesta')->map(function($item) {
                return [
                    'IdProducto' => $item->IdProducto,
                    'Codigo' => $item->Cirugia->Codigo,
                    'Nombre' => $item->Cirugia->Nombre,
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Tipo' => $item->Tipo,
                ];
            })->toArray(),

            'DiagnosticosPostSop' => $this->ReporteDiagnosticos->where('Contexto', 'post-sop')->map(function($item) {
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Codigo' => $item->Diagnostico->Codigo,
                    'Descripcion' => $item->Diagnostico->Descripcion,
                ];
            })->toArray(),

            'CirugiasRealizadas' => $this->ReporteCirugias->where('Contexto', 'realizada')->map(function($item) {
                return [
                    'IdProducto' => $item->IdProducto,
                    'Codigo' => $item->Cirugia->Codigo,
                    'Nombre' => $item->Cirugia->Nombre,
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Tipo' => $item->Tipo,
                ];
            })->toArray(),

            'Drenajes' => $this->DrenajesAnest->map(function($item) {
                return [
                    'IdTipoDrenaje' => $item->IdTipoDrenaje,
                    'Descripcion' => $item->TipoDrenaje->Descripcion,
                    'Cantidad' => $item->Cantidad,
                    'Observacion' => $item->Observacion,
                ];
            }),


            // encabezado de la solicitud
            'InfoSolicitudSop' => new SolicitudSopInfoResource($this->SolicitudSop),
        ];
    }
}
