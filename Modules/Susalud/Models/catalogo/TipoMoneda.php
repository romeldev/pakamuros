<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class TipoMoneda extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_TIPO_MONEDA';

    protected $fillable = [
        'CO_MONECODE',
        'NO_MONENAME',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
