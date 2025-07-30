<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Preventivo extends ModelSISPRO
{
    protected $table = 'm_preventivos';

    protected $primaryKey =  'IdPreventivo';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'Estado'
    ];
    protected $casts = [
        'Estado' => 'boolean',
    ];
}
