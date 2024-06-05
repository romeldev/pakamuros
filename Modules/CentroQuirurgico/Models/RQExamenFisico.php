<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQExamenFisico extends ModelBase
{
    protected $table = 'CqxRQExamenesFisico';
    public $primaryKey = 'IdExamenFisico';

    protected $fillable = [
        'CitaExamenClinico',
        'TriajeEdad',
        'TriajePresion',
        'TriajeTalla',
        'TriajeTemperatura',
        'TriajePeso',
        'TriajeFecha',
        'TriajePulso',
        'TriajeFrecRespiratoria',
        'TriajePerimCefalico',
        'TriajeFrecCardiaca',
        'TriajeSaturacion',
        'CondicionMaterna',
    ];
}
