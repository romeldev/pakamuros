<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReporteAnastesiologoResource extends JsonResource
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
            'IdReporteAnastesiologo' => $this->IdReporteAnastesiologo,
            'IdSolicitudSop' => $this->IdSolicitudSop,
            'IdDiagnosticoPreSop' => $this->IdDiagnosticoPreSop,
            'IdCirugiaPropuesta' => $this->IdCirugiaPropuesta,
            'IdDiagnosticoPostSop' => $this->IdDiagnosticoPostSop,
            'IdCirugiaRealizada' => $this->IdCirugiaRealizada,
            'UltimoAnastEnSala' => $this->UltimoAnastEnSala,
            'IdUltimoAnastesiologo' => $this->IdUltimoAnastesiologo,
            'IdAnestesiaAplicada' => $this->IdAnestesiaAplicada,
            'Grafica' => $this->Grafica,
            'Balance' => $this->Balance,
            'IdTipoRecuentaGasa' => $this->IdTipoRecuentaGasa,
            'RecuentoGasasObservacion' => $this->RecuentoGasasObservacion,
            'IdDrenajes' => $this->IdDrenajes,
            'NroDrenajeTabular' => $this->NroDrenajeTabular,
            'OtrosDrenajes' => $this->OtrosDrenajes,
            'Induccion' => $this->Induccion,
            'Mantenimiento' => $this->Mantenimiento,
            'RecuperacionPostAnestesica' => $this->RecuperacionPostAnestesica,
            'CondicionAbandonarSop' => $this->CondicionAbandonarSop,
            'Indicaciones' => $this->Indicaciones,
            'IdDestinoPaciente' => $this->IdDestinoPaciente,
        ];
    }
}
