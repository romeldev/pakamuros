<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class DiccionarioTrama extends ModelSISPRO
{
    protected $table = 'diacionario_tramas';

    protected $primaryKey =  'IdDiccionario';

    protected $fillable = [
        'Grupo',
        'Indice',
        'Tamano',
        'Obligatorio',
        'Formato',
        'Descripcion',
        'Observacion',
        'Valor',
    ];

    protected $casts = [
        'Grupo' => 'string',
        'Indice' => 'integer',
        'Tamano' => 'string',
        'Obligatorio' => 'string',
        'Formato' => 'string',
        'Descripcion' => 'string',
        'Observacion' => 'string',
    ];
}
