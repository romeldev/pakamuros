<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class EstadoMovimiento extends ModelSIGH
{
    protected $primaryKey   = "idEstadoMovimiento";
    protected $table = 'farmEstadosMovimientos';

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Estado')->get()->transform(function ($item) {
            return [
                'value' => $item->idEstadoMovimiento,
                'text'  => $item->Estado
            ];
        });
    }
}
