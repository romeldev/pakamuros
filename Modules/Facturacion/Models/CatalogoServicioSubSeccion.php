<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class CatalogoServicioSubSeccion extends ModelSIGH {

    protected $table = 'FactCatalogoServiciosSubSeccion';

    protected $primaryKey = 'IdServicioSubSeccion';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdServicioSeccion',
    ];

    protected $casts = [
        'IdServicioSeccion' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicioSubSeccion,
                'text'  => $item->Descripcion,
                'IdServicioSeccion'  => $item->IdServicioSeccion,
            ];
        });
    }
}
