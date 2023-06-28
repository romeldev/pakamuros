<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Sexo extends ModelSISPRO
{
    protected $table = 'm_sexos';

    protected $primaryKey =  'IdSexo';

    protected $fillable = [
        'Descripcion'
    ];
}
