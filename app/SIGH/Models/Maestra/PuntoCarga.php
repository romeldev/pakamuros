<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;
use App\SIGH\SIGHModels\Common\Servicio;

class PuntoCarga extends ModelSIGH {

    protected $table = 'FactPuntosCarga';

    protected $primaryKey = 'IdPuntoCarga';

    protected $fillable = [
        'Descripcion',
        'TipoPunto',
        'IdUPS',
        'idServicio',
    ];

    protected $casts = [
        'IdUPS' => 'integer',
        'idServicio' => 'integer',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idServicio', 'IdServicio');
    }
}
