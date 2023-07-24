<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class GrupoFocalizado extends ModelSISPRO
{
    protected $table = 'm_grupos_focalizados';

    protected $primaryKey =  'IdGrupoFocalizado';

    protected $fillable = [
        'Descripcion'
    ];
}
