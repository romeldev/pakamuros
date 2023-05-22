<?php

namespace App\SIGH\Models\Laboratorio;

use App\Models\ModelSIGH;

class ItemGrupo extends ModelSIGH {

    protected $table = 'LabItemsGrupos';

    protected $primaryKey = 'idItemGrupo';

    protected $fillable = [
        'Grupo',
    ];
}
