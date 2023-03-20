<?php

namespace App\SIGH\Negocios;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Servicio;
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
        $this->IdMedicoEnvia = $request->IdMedicoEnvia;
        $this->IdAtencion = $request->IdAtencion;
        $this->IdMedicoRecibe = $request->IdMedicoRecibe;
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

        // dd('estancia', $this->toArray());

        // Actualizar servicioEgreso en la atencion
        $this->atencion->update([
            'IdServicioEgreso' => $this->IdServicio
        ]);

        // configurar estancia anterior
        $ultimaEstancia->FechaDesocupacion = $this->FechaOcupacion;
        $ultimaEstancia->HoraDesocupacion = $this->HoraOcupacion;
        $ultimaEstancia->DiasEstancia = $ultimaEstancia->calDiasEstancia();
        $ultimaEstancia->save();
        // dd('ultimaEstancia', $ultimaEstancia->toArray());

        if($LlegoAlServicio) {
            // Se libera al paciente de camas si el servicio transferido no es observacion (llega al servicio en automatico)
            Cama::desocupar($this->atencion->IdPaciente);
        }
        return $this;
    }

    public function deleteData()
    {
        $atencion = $this->atencion;
        $estanciaAnterior = $atencion->estancias()->firstWhere('Secuencia', $this->Secuencia-1);

        // ESTANCIA ACTUAL
        if($this->IdCama){
            $camasDesocupadas = Cama::desocupar($atencion->IdPaciente);
        }
        $this->delete();

        // ESTANCIA ANTERIOR
        $estanciaAnterior->FechaDesocupacion = null;
        $estanciaAnterior->HoraDesocupacion = null;
        $estanciaAnterior->DiasEstancia = null;

        if($estanciaAnterior->LlegoAlServicio) {
            if($estanciaAnterior->IdCama) {
                // dd('volver a ocupar en el servicio anterior');
                Cama::ocupar($estanciaAnterior->IdCama, $this->atencion->IdPaciente);
            }
        }
        $estanciaAnterior->save();

        // Actualizar servicioEgreso en la atencion
        $atencion->update([
            'IdServicioEgreso' => $estanciaAnterior->IdServicio,
        ]);

        return true;
    }

    public function receive($IdCama=null)
    {
        $this->LlegoAlServicio = true;
        $this->IdCama = $IdCama;
        $this->save();

        // dd('calcular los dias en la estancia anterior');
        // $estanciaAnterior = $this->atencion->estancias()
        //     ->where('IdEstanciaHospitalaria', '<>', $this->IdEstanciaHospitalaria)
        //     ->latest('Secuencia')->first();
        $estanciaAnterior = Estancia::anterior($this->IdEstanciaHospitalaria);

        if($estanciaAnterior) {
            $estanciaAnterior->FechaDesocupacion = now()->format('Y-m-d');
            $estanciaAnterior->HoraDesocupacion = now()->format('h:i');
            $estanciaAnterior->DiasEstancia = $estanciaAnterior->calDiasEstancia();
            $estanciaAnterior->save();
        }
        // dd('estanciaAnterior', $estanciaAnterior->toArray());

        if($this->IdCama){
            Cama::ocupar($this->IdCama, $this->atencion->IdPaciente);
        }else {
            // dd('el servicio actual no require cama pero se libera al paciente de las camas');
            Cama::desocupar($this->atencion->IdPaciente);
        }
        return $this;
    }

    public function estanciaAnterior()
    {
        $estancia = \App\SIGH\Models\Common\Estancia::where('IdAtencion', $this->IdAtencion)
            ->where('Secuencia', $this->Secuencia-1)
            ->latest('Secuencia')
            ->first();

        dd('estancia', $estancia);
    }
}
