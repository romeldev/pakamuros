<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Servicio extends ModelSISPRO
{
    protected $table = 'm_servicios';

    protected $primaryKey =  'IdServicio';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion'
    ];
}
