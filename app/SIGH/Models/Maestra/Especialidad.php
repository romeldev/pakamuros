<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class Especialidad extends ModelSIGH {

    protected $table = 'Especialidades';
    protected $primaryKey = 'IdEspecialidad';

    protected $fillable = [
        'Nombre',
        'IdDepartamento',
        'TiempoPromedioAtencion',
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer'
    ];
}
