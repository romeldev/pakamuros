<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class IndiRestric extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_INDI_RESTRIC';

    protected $fillable = [
        'CO_INRESTRIC',
        'NO_INRESTRIC',
        'DE_INRESTRIC',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
