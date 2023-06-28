<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class DestinoAsegurado extends ModelSISPRO
{
    protected $table = 'm_destinos_asegurado';

    protected $primaryKey =  'IdDestinoAsegurado';

    protected $fillable = [
        'Descripcion'
    ];
}
