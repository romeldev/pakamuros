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
        return FuaTmp::updateOrCreate([
            'Disa' => $disa,
            'Lote' => $lote,
            'Numero' => $numero,
        ],[
            'Disa' => $disa,
            'Lote' => $lote,
            'Numero' => $numero,
        ]);
    }


    public static function next()
    {
        $fuaTmp = FuaTmp::orderBy('Numero')->first();

        if($fuaTmp) {
            $fuaTmp->delete();
            return $fuaTmp;
        }else {
            return null;
        }
    }
}
