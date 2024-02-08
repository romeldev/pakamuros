<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;

class FarmTipoCompra extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmTipoCompra";
    public $incrementing    = false;
    protected $primaryKey   = "idTipoCompra";

    protected $casts = [
        'idTipoCompra' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoCompra,
                'text'  => $item->descripcion,
                'CodigoMinsa' => $item->codigoMINSA,
            ];
        });
    }
}
