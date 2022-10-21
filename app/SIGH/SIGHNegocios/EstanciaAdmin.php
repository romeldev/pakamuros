<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\Estancia;
use App\SIGH\SIGHCommon\Servicio;
use Carbon\Carbon;

class EstanciaAdmin extends Estancia {

    public function saveData($request)
    {
        $servicio = Servicio::find($request->IdServicio);
        $atencion = Atencion::find($request->IdAtencion);
        $ultimaEstancia = $atencion->ultimaEstancia;

        // $LlegoAlServicio = false; // TODO: si no es observacion marcar como recibido en automatico
        $LlegoAlServicio = !$servicio->EsObservacionEmergencia;
        $IdProducto = $servicio->IdProducto;
        $Secuencia = $ultimaEstancia->Secuencia+1;
        $FechaHoraOcupacion = Carbon::parse($request->FechaHoraRecepcion);
        
        $this->IdServicio = $request->IdServicio;
        $this->IdMedicoOrdena = $request->IdMedicoOrdena;
        $this->IdAtencion = $request->IdAtencion;
        $this->IdMedicoOrdenaOrigen = $request->IdMedicoOrdenaOrigen;
        $this->IdDiagnostico = $request->IdDiagnostico;

        $this->FechaOcupacion = $FechaHoraOcupacion->format('d-m-Y');
        $this->HoraOcupacion = $FechaHoraOcupacion->format('H:i');
        $this->Secuencia = $Secuencia;
        $this->LlegoAlServicio = $LlegoAlServicio;
        $this->idProducto = $IdProducto;
        $this->IdUsuarioAuditoria = auth()->id();

        $this->FechaDesocupacion = null;
        $this->HoraDesocupacion = null;
        $this->IdCama = null;
        $this->DiasEstancia = null;
        $this->IdFacturacionServicio = null;
        $this->save();

        // Actualizar servicioEgreso en la atencion
        $this->atencion->update([
            'IdServicioEgreso' => $this->IdServicio
        ]);

        // configurar estancia anterior
        $ultimaEstancia->FechaDesocupacion = $this->FechaOcupacion;
        $ultimaEstancia->HoraDesocupacion = $this->HoraOcupacion;
        $ultimaEstancia->DiasEstancia = $ultimaEstancia->calDiasEstancia();   
        $ultimaEstancia->save();
        return $this;
    }

    public function deleteData()
    {
        $atencion = $this->atencion;
        $estanciaAnterior = $atencion->estancias()->firstWhere('Secuencia', $this->Secuencia-1);

        // ESTANCIA ACTUAL
        if($this->IdCama){
            self::desocuparCama($atencion->IdPaciente);
        }
        $this->delete();

        // ESTANCIA ANTERIOR
        $estanciaAnterior->FechaDesocupacion = null;
        $estanciaAnterior->HoraDesocupacion = null;
        $estanciaAnterior->DiasEstancia = null;   
        $estanciaAnterior->save();

        

        if($estanciaAnterior->IdCama && $estanciaAnterior->LlegoAlServicio){
            self::ocuparCama($estanciaAnterior->IdCama, $atencion->IdPaciente);
        }

        // Actualizar servicioEgreso en la atencion
        $atencion->update([
            'IdServicioEgreso' => $estanciaAnterior->IdServicio,
        ]);
        
        return true;
    }

    public function receive()
    {
        $this->LlegoAlServicio = true;
        $this->save();
        if($this->IdCama){
            self::ocuparCama($this->atencion->IdPaciente, $this->IdCama);
        }
        return $this;
    }

    public static function ocuparCama($IdPaciente, $IdCama)
    {
        self::desocuparCama($IdPaciente);
        $x = Cama::where('IdCama', $IdCama)
        ->update([
            'IdPaciente' => $IdPaciente,
            'IdEstadoCama' => 3,
        ]);
    }

    public static function desocuparCama($IdPaciente)
    {
        $x = Cama::where('IdPaciente', $IdPaciente)
        ->update([
            'IdPaciente' => null,
            'IdEstadoCama' => 1,
        ]);
    }
}