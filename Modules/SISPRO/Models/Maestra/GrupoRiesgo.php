<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class GrupoRiesgo extends ModelSISPRO
{
    protected $table = 'm_grupos_riesgo';

    protected $primaryKey =  'IdGrupoRiesgo';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion',
    ];
}
