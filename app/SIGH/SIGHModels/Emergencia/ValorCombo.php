<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class ValorCombo extends ModelSIGH {

    protected $table = 'Enfermeria_CatalogoValoresCombo';

    protected $primaryKey = 'IdVariable';

    protected $fillable = [
        'IdVariable',
        'IdValorCombo',
        'ComboTexto',
    ];
}
