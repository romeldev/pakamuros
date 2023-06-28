<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class CondicionMaterna extends ModelSISPRO
{
    protected $table = 'm_condiciones_maternas';

    protected $primaryKey =  'IdCondicionMaterna';

    protected $fillable = [
        'Descripcion'
    ];
}
