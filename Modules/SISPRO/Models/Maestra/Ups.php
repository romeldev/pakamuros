<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Ups extends ModelSISPRO
{
    protected $table = 'm_ups';

    protected $primaryKey =  'IdUps';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion'
    ];
}
