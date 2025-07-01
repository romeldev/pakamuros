<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class Producto extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_PRODUCTO';

    protected $fillable = [
        'CO_IAFACODE',
        'CO_PRODCODE',
        'NO_PRODNAME',
        'DE_TIPOPRODUCTO',
        'CO_IAFACODECIA',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
