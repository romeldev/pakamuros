<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;

class PacienteDatosAdd extends ModelSIGH {

    protected $table = 'PacientesDatosAdicionales';

    protected $primaryKey = 'idPaciente';

    public $incrementing = false;

    protected $fillable = [
        'idPaciente',
        'antecedentes',
        'antecedAlergico',
        'antecedObstetrico',
        'antecedQuirurgico',
        'antecedFamiliar',
        'antecedPatologico',
        'madreDNI',
        'madreApellidoPaterno',
        'madreApellidoMaterno',
        'madrePrimerNombre',
        'madreSegundoNombre',
        'NroOrdenHijo',
        'FNacimientoCalculada',
    ];

    protected $casts = [
        'idPaciente' => 'integer',
    ];
}
