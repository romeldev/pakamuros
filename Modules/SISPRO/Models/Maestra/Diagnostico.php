<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Diagnostico extends ModelSISPRO
{
    protected $table = 'm_diagnosticos';

    protected $primaryKey =  'IdDiagnostico';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'Activo',
    ];

    protected $casts = [
        'Activo' => 'boolean',
    ];
}
