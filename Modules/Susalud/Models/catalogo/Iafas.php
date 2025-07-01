<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class Iafas extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_IAFAS';

    protected $fillable = [
        'VA_FLAGFOTOS',
        'CO_SITEDSCODE',
        'CO_IAFASCODE',
        'NO_SHORTNAME',
        'NO_IAFASNAME',
        'DE_IAFASDIR1',
        'DE_HOSTNAME',
        'DE_IAFASRUCS',
        'NU_PORFCODE',
        'CO_APLCCODE',
        'DE_HOSTCONTI',
        'CO_STATEASOC',
        'CO_IAFASESPEC',
        'CO_DIASPLAZO',
        'CO_GRUPCIE10',
        'DE_HOSTFTP',
        'CO_TECNOLOGIA',
        'VA_FLAGSEG',
    ];

    protected $casts = [];

}
