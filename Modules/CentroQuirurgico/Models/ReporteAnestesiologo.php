<?php

namespace Modules\CentroQuirurgico\Models;

class ReporteAnestesiologo extends ReporteAc
{
    protected $attributes = [
        'TipoReporte' => self::TIPO_ANESTESIOLOGO,
    ];

    public function saveData($request)
    {
        // guardar diagnosticos post sop
        // guardar cirugias realizaadas

        $this->IdSolicitudSop = $request->IdSolicitudSop;
        $this->UltimoAnestEnSala = $request->UltimoAnestEnSala;
        $this->IdUltimoAnestesiologo = $request->IdUltimoAnestesiologo;
        $this->IdTipoAnestesiaAplicada = $request->IdTipoAnestesiaAplicada;
        $this->Grafica = $request->Grafica;
        $this->Balance = $request->Balance;
        $this->IdTipoRecuentoGasa = $request->IdTipoRecuentoGasa;
        $this->RecuentoGasasObservacion = $request->RecuentoGasasObservacion;
        $this->NroDrenajeTabular = $request->NroDrenajeTabular;
        $this->OtrosDrenajes = $request->OtrosDrenajes;
        $this->Induccion = $request->Induccion;
        $this->Mantenimiento = $request->Mantenimiento;
        $this->RecuperacionPostAnestesica = $request->RecuperacionPostAnestesica;
        $this->CondicionAbandonarSop = $request->CondicionAbandonarSop;
        $this->Indicaciones = $request->Indicaciones;
        $this->IdDestinoPaciente = $request->IdDestinoPaciente;
        $this->save();

        $this->saveCirugias('post-sop', $request->CirugiasRealizadas);
        $this->saveDiagnosticos('post-sop', $request->DiagnosticosPostSop);
        $this->saveDrenajes('post-sop', $request->IdDrenajes);

        dd('reporte', $this->toArray());


        return $this;
    }
}
