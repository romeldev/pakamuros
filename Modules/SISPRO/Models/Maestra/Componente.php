<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Componente extends ModelSISPRO
{
    protected $table = 'm_componentes';

    protected $primaryKey =  'IdComponente';

    protected $fillable = [
        'Descripcion'
    ];
}
