<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;

class RecetaEspecialCorrelativo extends ModelSIGH
{
    use Compoships;
    protected $table        = "RecetaEspecialCorrelativo";
    public $incrementing    = false;
    protected $primaryKey   = "Id";

    protected $fillable = [
        'Serie',
        'Correlativo',
        'NumeroInicial',
        'NumeroFinal'
    ];

    protected $casts = [

    ];

    public static function correlativo(){
        $receta = RecetaEspecialCorrelativo::first();
        $correlativo = str_pad(intval($receta->Correlativo)+1, 8, '0', STR_PAD_LEFT);
        return (object) [
            'Serie' => $receta->Serie,
            'Correlativo' => $correlativo,
        ];
    }

}
