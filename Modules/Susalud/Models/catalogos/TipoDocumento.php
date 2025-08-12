<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class TipoDocumento extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_TIPO_DOCUMENTO';

    protected $fillable = [
        'CO_DNICODE',
        'NO_DNINAME',
        'DE_NOMCORTO',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
