<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQSeguimiento extends ModelBase
{
    protected $table = 'CqxRQSeguimientos';
    public $primaryKey = 'IdSeguimiento';

    protected $fillable = [
        'IdTipo',
        'IdCuenta',
        'IdPaciente',
        'IdEspecialidad',
        'IdDiagnostico',
        'IdProcedimiento',
        'DescripcionEKG',
    ];
}
