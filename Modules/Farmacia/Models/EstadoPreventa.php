<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class EstadoPreventa extends ModelSIGH
{
    protected $primaryKey   = "idEstadoPreventa";
    protected $table = 'farmEstadosPreventa';

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Estado')->get()->transform(function ($item) {
            return [
                'value' => $item->idEstadoPreventa,
                'text'  => $item->Estado
            ];
        });
    }
}
