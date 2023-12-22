<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class PartidaPresupuestal extends ModelSIGH {

    protected $table = 'FactPartidasPresupuestales';

    protected $primaryKey = 'IdPartidaPresupuestal';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdPartidaSeccion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdPartidaPresupuestal,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
