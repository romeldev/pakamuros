<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Medicamento extends ModelSISPRO
{
    protected $table = 'm_medicamentos';

    protected $primaryKey =  'IdMedicamento';

    protected $fillable = [
        'Codigo',
        'Nombre',
        'Precentacion',
        'Concentracion',
        'FormaFarmaceutica',
    ];
}
