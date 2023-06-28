<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class TipoAtencion extends ModelSISPRO
{
    protected $table = 'm_tipos_atenciones';

    protected $primaryKey =  'IdTipoAtencion';

    protected $fillable = [
        'Descripcion'
    ];
}
