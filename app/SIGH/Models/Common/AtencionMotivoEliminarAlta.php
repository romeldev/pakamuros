<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class AtencionMotivoEliminarAlta extends ModelSIGH {

    protected $table = 'AtencionesMotivoEliminarAlta';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'IdAtencion',
        'motivo',
        'idusuario',
        'fecha',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'idusuario' => 'integer',
        'fecha' => 'datetime',
    ];
}
