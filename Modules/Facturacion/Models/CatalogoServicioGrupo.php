<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class CatalogoServicioGrupo extends ModelSIGH {

    protected $table = 'FactCatalogoServiciosGrupo';

    protected $primaryKey = 'IdServicioGrupo';

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    protected $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicioGrupo,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
