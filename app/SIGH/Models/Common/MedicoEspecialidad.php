<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use App\SIGH\SIGHModels\Maestra\Especialidad;

class MedicoEspecialidad extends ModelSIGH {

    protected $table = 'MedicosEspecialidad';

    protected $primaryKey = 'IdMedicoEspecialidad';

    protected $fillable = [
        'IdEspecialidad',
        'IdMedico',
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer',
        'IdMedico' => 'integer',
    ];

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

}
