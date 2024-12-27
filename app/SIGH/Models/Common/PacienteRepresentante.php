<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class PacienteRepresentante extends ModelBase {

    protected $table = 'PacienteRepresentantes';

    protected $primaryKey = 'IdRepresentante';

    public $timestamps = false;

    protected $fillable = [
        'IdPaciente',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'PrimerNombre',
        'SegundoNombre',
        'IdTipoDoc',
        'NroDocumento',
        'Activo',
    ];

    protected $casts = [
        'IdPaciente' => 'integer',
        'IdTipoDoc' => 'integer',
        'Activo' => 'boolean',
    ];


}
