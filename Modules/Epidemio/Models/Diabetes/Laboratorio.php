<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Laboratorio extends ModelBase
{
    protected $table        = "DiabetesLab";
    protected $primaryKey   = "IdLab";
    public $timestamps      = false;

    protected $fillable     = [
        'IdSeguimiento',
        'Glicemia',
        'GlicemiaPostPrandial',
        'TTG',
        'HemoGlicolisada',
        'Microalbuminuria',
        'Proteinuria',
        'ColesterolLDL',
        'ColesterolHDL',
        'ColesterolTotal',
        'Trigliceridos',
        'CreatininaSerica',
        'IdEstadoCaso',
    ];

    public function estado()
    {
        return $this->belongsTo(EstadoCaso::class, 'IdEstadoCaso', 'IdEstadoCaso')->withDefault();
    }

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }
}
