<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class Ipress extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_IPRESS';

    protected $fillable = [
        'DEPARTAMENTO',
        'CO_IPRESSCODE',
        'CO_RENIPRESS',
        'DE_IPRESSCOMERC',
        'CO_SEDERIMAC',
        'CO_SEDEPACIF',
        'DE_IPRESSRUCS',
        'DISTRITO',
        'PROVINCIA',
        'ESTADO',
        'DE_IPRESSRSOC',
        'DIRECCION',
        'COD_DIRECCION',
        'VA_IPRESSOBLIG',
        'FE_PLANTRAB',
    ];

    protected $casts = [];
}
