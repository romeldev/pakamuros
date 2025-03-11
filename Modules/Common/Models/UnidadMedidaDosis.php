<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class UnidadMedidaDosis extends ModelSIGH
{
    protected $primaryKey   = "Id";
    protected $table = 'UnidadMedidaDosis';

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Id')->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                'text'  => $item->Descripcion,
                'abrev' => $item->Abreviatura,
            ];
        });
    }
}
