<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class ReferenciaTransporte extends ModelBase {

    protected $table = 'RefReferenciasTransportes';

    protected $primaryKey = 'IdReferenciaTransporte';

    public $timestamps = false;

    protected $fillable = [
        'IdReferencia',
        'IdTipoTransporte',
    ];

    protected $casts = [
        'IdReferencia' => 'integer',
        'IdTipoTransporte' => 'integer',
    ];
}

