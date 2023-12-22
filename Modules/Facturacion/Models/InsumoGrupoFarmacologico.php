<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class InsumoGrupoFarmacologico extends ModelSIGH {

    protected $table = 'FactInsumosGrupoFarmacologico';

    protected $primaryKey = 'IdGrupoFarmacologico';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdGrupoFarmacologico,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
