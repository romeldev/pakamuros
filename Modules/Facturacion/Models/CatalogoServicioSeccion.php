<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class CatalogoServicioSeccion extends ModelSIGH {

    protected $table = 'FactCatalogoServiciosSeccion';

    protected $primaryKey = 'IdServicioSeccion';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdServicioSubGrupo',
    ];

    protected $casts = [
        'IdServicioSubGrupo' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicioSeccion,
                'text'  => $item->Descripcion,
                'IdServicioSubGrupo'  => $item->IdServicioSubGrupo,
            ];
        });
    }
}
