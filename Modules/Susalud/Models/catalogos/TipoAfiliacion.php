<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class TipoAfiliacion extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_TIPO_AFILIACION';

    protected $fillable = [
        'CO_AFICODE',
        'NO_AFINAME',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
