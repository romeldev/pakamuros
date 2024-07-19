<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;

class Seguimiento extends ModelBase
{
    protected $table        = "DiabetesSeguimientos";
    protected $primaryKey   = "IdSeguimiento";

    protected $fillable     = [
        'IdPaciente',
        'IdCuentaAtencion',
        'Edad',
        'TelefonoAcompanante',
        'IdGradoInstruccion',
        'Asegurado',
        'IdTipoSeguro',
        'OtroSeguro',
        'EESS',
    ];

    protected $casts = [
        'IdPaciente' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'Edad' => 'integer',
        'IdGradoInstruccion' => 'integer',
        'Asegurado' => 'integer',
        'IdTipoSeguro' => 'integer',
        'EESS' => 'string',
        'TelefonoAcompanante' => 'string',
        'OtroSeguro' => 'string',
    ];

    public function captacion()
    {
        return $this->hasOne(Captacion::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function paciente(){
        return $this->belongsTo(Paciente::class, 'IdPaciente')->withDefault();
    }

    public function atencion(){
        return $this->belongsTo(Atencion::class, 'IdAtencion')->withDefault();
    }

    public function laboratorio()
    {
        return $this->hasOne(Laboratorio::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function comorbilidad()
    {
        return $this->hasOne(Comorbilidad::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function complicacion()
    {
        return $this->hasOne(Complicacion::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function tratamiento()
    {
        return $this->hasOne(Tratamiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function saveData($request): Seguimiento
    {
        $this->EESS = $request->EESS;
        $this->Edad = $request->Edad;
        $this->TelefonoAcompanante = $request->TelefonoAcompanante;
        $this->IdGradoInstruccion = $request->IdGradoInstruccion;
        $this->Asegurado = $request->Asegurado;
        $this->IdTipoSeguro = $request->IdTipoSeguro;
        $this->OtroSeguro = $request->OtroSeguro;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdCuentaAtencion = $request->IdCuentaAtencion;
        $this->save();
        return $this;
    }
}
