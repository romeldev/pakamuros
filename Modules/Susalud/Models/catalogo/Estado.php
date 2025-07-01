<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class Estado extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_ESTADO';

    protected $fillable = [
        'CO_ESTACODE',
        'NO_ESTADONAME',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
