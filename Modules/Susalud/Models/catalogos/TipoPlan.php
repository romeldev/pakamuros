<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class TipoPlan extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_TIPO_PLAN';

    protected $fillable = [
        'CO_TIPOPLAN',
        'NO_TIPOPLAN',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
