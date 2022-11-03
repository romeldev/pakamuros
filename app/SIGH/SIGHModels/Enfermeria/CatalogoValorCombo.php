<?php

namespace App\SIGH\SIGHModels\Enfermeria;

use App\Models\ModelSIGH;

class CatalogoValorCombo extends ModelSIGH {

    protected $table = 'Enfermeria_CatalogoValoresCombo';

    protected $primaryKey = 'IdValorCombo';

    protected $fillable = [
        'IdVariable',
        'ComboTexto',
    ];

    protected $casts = [
        'IdVariable' => 'integer'
    ];
}
