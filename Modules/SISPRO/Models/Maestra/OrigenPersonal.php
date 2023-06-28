<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class OrigenPersonal extends ModelSISPRO
{
    protected $table = 'm_origenes_personal';

    protected $primaryKey =  'IdOrigenPersonal';

    protected $fillable = [
        'Descripcion'
    ];
}
