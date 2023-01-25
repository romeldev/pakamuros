<?php

namespace App\SIGH\Models\ConsultaExterna;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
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
        if($this->idAtencion==null){
            $this->idAtencion = $request->IdAtencion;
            $this->NroHistoriaClinica = $request->NroHistoria;
            $this->TriajeFecha = now();
            $this->TriajeEdad = $request->TriajeEdad;

            $atencion = $this->atencion;
            $this->TriajeEdad = $atencion->EdadAnios;
        }

        $this->TriajePresion = $request->PresionSistolica.'/'.$request->PresionDiastolica;
        $this->TriajeTalla = $request->Talla;
        $this->TriajeTemperatura = $request->Temperatura;
        $this->TriajePeso = $request->Peso;
        $this->TriajePulso = $request->Pulso;
        $this->TriajeFrecRespiratoria = $request->FrecRespiratoria;
        $this->TriajeFrecCardiaca = $request->FrecCardiaca;
        $this->TriajeSaturacion = $request->SatO2;
        // $this->TriajePerimCefalico = $request->TriajePerimCefalico;
        // $this->TriajeOrigen = $request->TriajeOrigen;
        // $this->TriajePerimAbdominal = $request->TriajePerimAbdominal;

        $this->TriajeIdUsuario = auth()->id();
        $this->save();
        // dd('triaje', $this->toArray());

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
