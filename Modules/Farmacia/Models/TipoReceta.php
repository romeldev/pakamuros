<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class TipoReceta extends ModelSIGH
{
    protected $primaryKey   = "idTipoReceta";
    protected $table = 'farmTipoReceta';

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('tipoReceta')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoReceta,
                'text'  => $item->tipoReceta
            ];
        });
    }
}
