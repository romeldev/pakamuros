<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\SubClasificacionDx;

class EvolucionPrescripcion extends ModelBase {

    protected $table = 'evolucion_prescripciones';

    protected $primaryKey = 'IdPrescripcion';

    public $timestamps = false;

    protected $fillable = [
        'IdEvolucion',
        'Descripcion',
    ];

    protected $casts = [
        'IdEvolucion' => 'integer',
        'Descripcion' => 'array',
    ];

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion')->withDefault();
    }
}
