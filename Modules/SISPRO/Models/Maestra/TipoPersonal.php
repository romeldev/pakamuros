<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class TipoPersonal extends ModelSISPRO
{
    protected $table = 'm_tipos_personal';

    protected $primaryKey =  'IdTipoPersonal';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion'
    ];
}
