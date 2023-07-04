<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class CategoriaEess extends ModelSISPRO
{
    protected $table = 'm_categorias_eess';

    protected $primaryKey =  'IdCategoriaEess';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion',
        'Nivel',
        'Abreviatura',
    ];
}
