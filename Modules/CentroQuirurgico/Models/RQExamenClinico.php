<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQExamenClinico extends ModelBase
{
    protected $table = 'CqxRQExamenesClinicos';
    public $primaryKey = 'IdExamenClinico';

    protected $fillable = [
        'AperturaBucal',
        'ProfusionMandibular',
        'DistanciaTiromentoniana',
        'Retrognatia',
        'MovilidadCervical',
        'Mallampati',
    ];

    protected $casts = [
        'ProfusionMandibular' => 'integer',
        'AperturaBucal' => 'boolean',
        'DistanciaTiromentoniana' => 'boolean',
        'Retrognatia' => 'boolean',
        'MovilidadCervical' => 'boolean',
    ];
}
