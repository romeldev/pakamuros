<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Seguimiento extends ModelBase
{
    protected $table        = "DiabetesSeguimientos";
    protected $primaryKey   = "IdSeguimiento";
    public $timestamps      = false;

    protected $fillable     = [
        'IdPaciente',
        'Edad',
        'TelefonoAcompanante',
        'IdGradoInstruccion',
        'Asegurado',
        'IdTipoSeguro',
        'OtroSeguro',
    ];

    public function captacion(){
        return $this->hasOne(Captacion::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function laboratorio(){
        return $this->hasOne(Laboratorio::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function comorbilidad(){
        return $this->hasOne(Comorbilidad::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function complicacion(){
        return $this->hasOne(Complicacion::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function tratamiento(){
        return $this->hasOne(Tratamiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }
}
