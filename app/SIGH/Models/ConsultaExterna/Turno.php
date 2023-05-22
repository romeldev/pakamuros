<?php

namespace App\SIGH\Models\ConsultaExterna;

use App\Models\ModelSIGH;

class Turno extends ModelSIGH {

    protected $table = 'Turnos';

    protected $primaryKey = 'IdTurno';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'HoraInicio',
        'HoraFin',
        'IdTipoServicio',
        'IdEspecialidad',
        'IdTipoTurnoRef',
    ];

    protected $casts = [
        'IdTipoServicio' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdTipoTurnoRef' => 'integer',
    ];
}
