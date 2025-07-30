<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class AtencionMotivoEliminarAlta extends ModelSIGH {

    protected $table = 'AtencionesMotivoEliminarAlta';

    protected $primaryKey = 'IdAtencionesMotivoEliminarAlta';

    public $incrementing = false;

    protected $fillable = [
        'IdAtencion',
        'motivo',
        'idusuario',
        'fecha',

    ];
    protected $casts = [
        'IdAtencionesMotivoEliminarAlta' => 'integer',
        'IdAtencion' => 'integer',
        'idusuario' => 'integer',
        'fecha' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'idusuario', 'IdEmpleado')->withDefault();
    }
}
