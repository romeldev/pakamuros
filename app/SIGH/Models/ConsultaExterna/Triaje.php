<?php

namespace App\SIGH\Models\ConsultaExterna;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;

class AtencionCe extends AtencionCe {

    protected $table = 'atencionesCe';

    protected $primaryKey = 'idAtencion';

    public $incrementing = false;

    protected $fillable = [
        'NroHistoriaClinica',
        'TriajeEdad',
        'TriajePresion',
        'TriajeTalla',
        'TriajeTemperatura',
        'TriajePeso',
        'TriajeFecha',
        'TriajeIdUsuario',
        'TriajePulso',
        'TriajeFrecRespiratoria',
        'TriajePerimCefalico',
        'TriajeFrecCardiaca',
        'TriajeOrigen',
        'TriajePerimAbdominal',
        'TriajeSaturacionOxigeno',
    ];

    protected $casts = [
        'idAtencion' => 'integer',
        'CitaFecha' => 'datetime',
        'CitaFechaAtencion' => 'datetime',
        'TriajeFecha' => 'datetime',
    ];

    public function admision()
    {
        return $this->belongsTo(Atencion::class, 'idAtencion', 'IdAtencion')->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'NroHistoriaClinica', 'NroHistoriaClinica')->withDefault();
    }

    public function saveTriaje($request)
    {
        if($this->idAtencion){
            $this->idAtencion = $request->idAtencion;
            $this->TriajeFecha = now();
        }

        $this->TriajeEdad = $request->TriajeEdad;
        $this->TriajePresion = $request->TriajePresion;
        $this->TriajeTalla = $request->TriajeTalla;
        $this->TriajeTemperatura = $request->TriajeTemperatura;
        $this->TriajePeso = $request->TriajePeso;
        $this->TriajeIdUsuario = $request->TriajeIdUsuario;
        $this->TriajePulso = $request->TriajePulso;
        $this->TriajeFrecRespiratoria = $request->TriajeFrecRespiratoria;
        $this->TriajePerimCefalico = $request->TriajePerimCefalico;
        $this->TriajeFrecCardiaca = $request->TriajeFrecCardiaca;
        $this->TriajeOrigen = $request->TriajeOrigen;
        $this->TriajePerimAbdominal = $request->TriajePerimAbdominal;
        $this->TriajeSaturacionOxigeno = $request->TriajeSaturacionOxigeno;
        $this->save();
        // dd('triaje', $this->toArray());
        return $this;
    }
}
