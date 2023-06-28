<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class ModalidadAtencion extends ModelSISPRO
{
    protected $table = 'm_modalidades_atenciones';

    protected $primaryKey =  'IdModalidadAtencion';

    protected $fillable = [
        'Descripcion'
    ];
}
