<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class PuntoCargaHL7Type extends ModelSIGH {

    protected $table = 'FactPuntosCargaHL7Types';
    protected $primaryKey = 'IdHL7Type';
    protected $keyType = 'string';

    protected $fillable = [
        'IdPuntoCarga',
        'HL7Type',
    ];

    protected $casts = [
        'IdPuntoCarga' => 'integer',
    ];
}
