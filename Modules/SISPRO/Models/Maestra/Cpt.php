<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Cpt extends ModelSISPRO
{
    protected $table = 'm_cpts';

    protected $primaryKey =  'IdProcedimiento';

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];
}
