<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class Filiacion extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_TIPO_FILIACION';

    protected $fillable = [
        'CO_FILIACIONCODE',
        'NO_NAMEFILIACION',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
