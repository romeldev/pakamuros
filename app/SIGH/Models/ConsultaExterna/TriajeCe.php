<?php

namespace App\SIGH\Models\ConsultaExterna;

use App\SIGH\Models\Maestra\TipoServicio;

class TriajeCe extends AtencionCe {

    protected static function booted()
    {
        static::addGlobalScope('soloCE', function ($query) {
            $query->whereHas('atencion', function($query) {
                return $query->where('IdTipoServicio', TipoServicio::CONSULTORIOS_EXTERNA);
            });
        });
    }

    public function saveData($request)
    {   
         
        if($this->Atencion) {
            $this->NroHistoriaClinica = $this->Atencion->Paciente->NroHistoria;
            $this->TriajeEdad = $this->Atencion->EdadAnios;
          


        }
        // if($this->Paciente)
        // {
        //     $this->Paciente->IdCondicionMaterna = $request->IdCondicionMaterna;
        //     $this->Paciente->EsGestante = $request->IdCondicionMaterna;

        //     $this->Paciente->save();  
        // }
  
        if(!$this->TriajaFechaRegistro) {
            $this->TriajeFechaRegistro = now();
        }

        if(!$this->TriajeFecha) {
            $this->TriajeFecha = now();
        }

        $this->TriajePresion = $request->Presion;
        $this->TriajeTalla = $request->Talla;
        $this->TriajeTemperatura = $request->Temperatura;
        $this->TriajePeso = $request->Peso;
        $this->TriajePulso = $request->Pulso;
        $this->TriajeFrecRespiratoria = $request->FrecRespiratoria;
        $this->TriajeFrecCardiaca = $request->FrecCardiaca;
        $this->TriajeSaturacion = $request->SatO2;
        $this->CondicionMaterna = $request->CondicionMaterna;
        $this->TriajeIdUsuario = auth()->id();
        $this->TriajePab = $request->Pab;
        $this->IdEmpleadoAutoriza = $request->IdEmpleadoAutoriza;
        $this->save();
        // dd('TriajeCe', $this->toArray());
        return $this;
    }




    public function deleteData()
    {
        $this->TriajeFecha = null;
        $this->TriajeEdad = null;
        $this->TriajePresion = null;
        $this->TriajeTalla = null;
        $this->TriajeTemperatura = null;
        $this->TriajePeso = null;
        $this->TriajePulso = null;
        $this->TriajeFrecRespiratoria = null;
        $this->TriajeFrecCardiaca = null;
        $this->TriajeSaturacion = null;
        $this->TriajeIdUsuario = null;
        $this->TriajeFechaRegistro = null;
        $this->CondicionMaterna = null;
        $this->IdEmpleadoAutoriza = null;
        $this->save();
        return true;

        // return $this->delete();
    }
}
