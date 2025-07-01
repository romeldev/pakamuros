<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class Genero extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_GENERO';

    protected $fillable = [
        'CO_GECODE',
        'NO_GENAME',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
