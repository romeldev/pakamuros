<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;

class TipoProceso extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmTipoProceso";
    public $incrementing    = false;
    protected $primaryKey   = "idTipoProceso";

    protected $fillable = [
        'codigoMINSA',
        'Descripcion',
    ];

    protected $casts = [
        'idTipoProceso' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoProceso,
                'text'  => $item->descripcion,
                'CodigoMinsa' => $item->codigoMINSA,
            ];
        });
    }
}
