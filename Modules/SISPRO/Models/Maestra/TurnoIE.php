<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class TurnoIE extends ModelSISPRO
{
    protected $table = 'm_turnos_ie';

    protected $primaryKey =  'IdTurno';

    protected $fillable = [
        'Descripcion',
    ];
}
