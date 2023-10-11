<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;

class FuaTmp extends ModelSISPRO {

    protected $table = 'fua_tmps';

    protected $primaryKey =  'IdTmp';

    public $timestamps = false;

    protected $fillable = [
        'Disa',
        'Lote',
        'Numero',
    ];

    protected $casts = [
        'IdTmp' => 'integer'
    ];

    public static function add($disa, $lote, $numero)
    {
        FuaTmp::updateOrCreate([
            'Disa' => $disa,
            'Lote' => $lote,
            'Numero' => $numero,
        ],[
            'Disa' => $disa,
            'Lote' => $lote,
            'Numero' => $numero,
        ]);
    }
}
