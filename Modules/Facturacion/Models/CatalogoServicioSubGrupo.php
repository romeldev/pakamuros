<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class CatalogoServicioSubGrupo extends ModelSIGH {

    protected $table = 'FactCatalogoServiciosSubGrupo';

    protected $primaryKey = 'IdServicioSubGrupo';

    protected $fillable = [
        'Descripcion',
        'Codigo',
        'IdServicioGrupo',
    ];

    protected $casts = [
        'IdServicioGrupo' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicioSubGrupo,
                'text'  => $item->Descripcion,
                'IdServicioGrupo' => $item->IdServicioGrupo
            ];
        });
    }
}
