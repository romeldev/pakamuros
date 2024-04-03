<?php

namespace Modules\Firma\Models;

use App\Models\ModelBase;

class Firmate extends ModelBase {

    protected $table = 'FirmaFirmantes';

    protected $primaryKey = 'IdFirmante';

    public $timestamps = false;

    protected $fillable = [
        'IdUsuario',
        'FechaFirma',
    ];

    protected $casts = [
        'IdUsuario' => 'integer',
        'Info' => 'array',
    ];

}
