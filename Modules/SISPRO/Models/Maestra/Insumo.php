<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Insumo extends ModelSISPRO
{
    protected $table = 'm_insumos';

    protected $primaryKey =  'IdInsumo';

    protected $fillable = [
        'Codigo',
        'Nombre',
        'Precentacion',
        'Concentracion',
        'FormaFarmaceutica',
        'Activo',
    ];

    protected $casts = [
        'Activo' => 'boolean',
    ];
}
