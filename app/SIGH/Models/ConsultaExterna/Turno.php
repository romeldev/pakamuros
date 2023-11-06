<?php

namespace App\SIGH\Models\ConsultaExterna;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\Maestra\TipoTurno;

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
        'Pakamuros'
    ];

    protected $casts = [
        'IdTipoServicio' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdTipoTurnoRef' => 'integer',
    ];

    public function TipoServicio(){
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio');
    }

    public function TipoTurno(){
        return $this->belongsTo(TipoTurno::class,'IdTurno');
    }

}
