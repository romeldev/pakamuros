<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class EstadoCivil extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_ESTADO_CIVIL';

    protected $fillable = [
        'CO_ESCIVIL',
        'NO_ESCIVIL',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
