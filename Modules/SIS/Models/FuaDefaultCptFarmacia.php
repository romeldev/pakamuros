<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaDefaultCptFarmacia extends ModelEXT {

    protected $table = 'FuaDefaultsCptFarmacia';

    protected $primaryKey =  'id';

    protected $fillable = [
        'codigo',
        'tipo',
        'idPuntoCarga',
        'EsMedicamento',
    ];

    protected $casts = [
        'idPuntoCarga' => 'integer',
        'EsMedicamento' => 'integer',
    ];
}
