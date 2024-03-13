<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Preventivo extends ModelSISPRO
{
    protected $table = 'm_preventivos';

    protected $primaryKey =  'IdPreventivo';

    const TC_TEXT = 'text';

    const TC_CHECKBOX = 'checkbox';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'TipoCampo',
        'OpcionesCampo',
    ];
}
