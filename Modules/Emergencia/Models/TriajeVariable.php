<?php

namespace Modules\Emergencia\Models;

use App\SIGH\Models\Common\ModelEXT;

class TriajeVariable extends ModelEXT {

    protected $table = "TriajeVariable";

    protected $primaryKey = 'IdTriajeVariable';

    CONST PESO = 1; 
    CONST TALLA = 2;
    CONST PS = 4;
    CONST PD = 5;
    CONST TEMP = 6;
    CONST FC = 7;
    CONST FR = 8;
    CONST PULSO = 9;
    CONST SAT = 10;

    protected $fillable = [
        'TriajeVariable',
        'EsAntropometrica',
        'TieneLimiteMedicion',
        'EdadDiaLimiteMinima',
        'EdadDiaLimiteMaxima',
        'EsDatoObligatorio',
        'EsActivo',
    ];

    protected $casts = [
        'EsAntropometrica' => 'boolean',
        'TieneLimiteMedicion' => 'boolean',
        'EsDatoObligatorio' => 'boolean',
        'EsActivo' => 'boolean',
    ];

    public function valoresNormales()
    {
        return $this->hasMany(TriajeValorNormal::class, 'IdTriajeVariable', 'IdTriajeVariable');
    }
}
