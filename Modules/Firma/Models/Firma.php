<?php

namespace Modules\Firma\Models;

use Modules\Firma\Traits\Uuid;

class Firma extends BaseModel
{
    use Uuid;

    protected $table = 'Firmas';

    protected $primaryKey = 'IdFirma';

    protected $fillable = [
        'IdDoc',
        'IdEmpleado',
        'EmpleadoInfo',
        'Info',
    ];

    protected $casts = [
        'IdDoc' => 'string',
        'IdEmpleado' => 'integer',
        'EmpleadoInfo' => 'array',
        'Info' => 'array',
    ];
}
