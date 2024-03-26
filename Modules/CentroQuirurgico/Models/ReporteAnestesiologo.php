<?php

namespace Modules\CentroQuirurgico\Models;

class ReporteAnestesiologo extends ReporteAc
{
    protected $attributes = [
        'TipoReporte' => self::TIPO_ANESTESIOLOGO,
    ];

    public function saveData($request)
    {
        $this->IdSolicitudSop = $request->IdSolicitudSop;

        $this->FechaInicioAnestesia = $request->FechaInicioAnestesia;
        $this->FechaFinAnestesia = $request->FechaFinAnestesia;
        $this->FechaInicioCirugia = $request->FechaInicioCirugia;
        $this->FechaFinCirugia = $request->FechaFinCirugia;

        $this->UltimoAnestEnSala = $request->UltimoAnestEnSala;
        $this->IdUltimoAnestesiologo = $request->IdUltimoAnestesiologo;
        $this->IdTipoAnestesiaAplicada = $request->IdTipoAnestesiaAplicada;
        $this->OtraAnestesiaAplicada = $request->OtraAnestesiaAplicada;
        $this->Grafica = $request->Grafica;
        $this->Balance = $request->Balance;
        $this->IdTipoRecuentoGasa = $request->IdTipoRecuentoGasa;
        $this->RecuentoGasasObservacion = $this->IdTipoRecuentoGasa==2 ? $request->RecuentoGasasObservacion : null;
        $this->Induccion = $request->Induccion;
        $this->Mantenimiento = $request->Mantenimiento;
        $this->RecuperacionPostAnestesica = $request->RecuperacionPostAnestesica;
        $this->CondicionAbandonarSop = $request->CondicionAbandonarSop;
        $this->Indicaciones = $request->Indicaciones;
        $this->IdDestinoPaciente = $request->IdDestinoPaciente;
        $this->IdServicioDestino = $this->IdDestinoPaciente == 4 ? $request->IdServicioDestino : null;
        $this->OtroDestinoPaciente = $this->IdDestinoPaciente == 5 ? $request->OtroDestinoPaciente : null;

        $this->save();


        $this->saveDiagnosticos('post-sop', $request->DiagnosticosPostSop);
        $this->saveCirugias('realizada', $request->CirugiasRealizadas);
        $this->saveDrenajes('anest', $request->Drenajes);

        // $this->load([
        //     'ReporteAcDiagnosticos.Diagnostico',
        //     'ReporteAcCirugias.Cirugia',
        //     'ReporteAcDrenajes.Drenaje',
        // ]);

        // dd('reporteAnestesiologo', $this->toArray());

        return $this;
    }

    public function calcReport($IdProgramacion)
    {
        
        $programacion = Programacion::find($IdProgramacion);


        $diagnosticos = collect([]);

        foreach($programacion->programacionDiagnosticos as $item) {
            $diagnosticos->push(new ReporteAcDiagnostico([
                'IdDiagnostico' => $item->IdDiagnostico,
                'Contexto' => 'pre-sop',
            ]));
            $diagnosticos->push(new ReporteAcDiagnostico([
                'IdDiagnostico' => $item->IdDiagnostico,
                'Contexto' => 'pos-sop',
            ]));
        }

        $cirugias = collect([]);

        foreach($programacion->programacionDiagnosticos as $item) {
            $cirugias->push(new ReporteAcCirugia([
                'IdDiagnostico' => $item->IdDiagnostico,
                'Contexto' => 'pre-sop',
            ]));
            $cirugias->push(new ReporteAcCirugia([
                'IdDiagnostico' => $item->IdDiagnostico,
                'Contexto' => 'pos-sop',
            ]));
        }

        dd($diagnosticos->toArray());

        $programacion->programacionDiagnosticos->map(function($item) use ($diagnosti) {
            return new ReporteAcDiagnostico([
                'IdDiagnostico' => $item->IdDiagnostico,
                'Contexto' => 'presop',
            ]);
        });

        $cirugiasPropuestas = $programacion->programacionProcedimientos->map(function($item) {
            return new ReporteAcCirugia([
                'IdProducto' => $item->IdProducto,
                'IdDiagnostico' => $item->IdDiagnostico,
                'Tipo' => $item->Tipo,
                'Contexto' => 'propuesta',
            ]);
        });

        $this->IdTipoAnestesiaAplicada = $programacion->IdTipoAnestesia;

        $this->setRelation('ReporteDiagnosticos', $diagnosticosPreSop);
        $this->setRelation('ReporteCirugias', $diagnosticosPreSop);



        dd($this->toArray());


        dd('calc', $programacion->toArray());
    }
}
