<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class InstitucionSeguro extends ModelSISPRO
{
    protected $table = 'm_instituciones_seguro';

    protected $primaryKey =  'IdInstitucionSeguro';

    protected $fillable = [
        'Descripcion'
    ];
}
