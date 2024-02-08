<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Cpms extends ModelSISPRO
{
    protected $table = 'm_cpms';

    protected $primaryKey =  'IdProcedimiento';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'Activo',
    ];

    protected $casts = [
        'Activo' => 'boolean',
    ];
}
