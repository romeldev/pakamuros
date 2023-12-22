<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class InsumoSubGrupoFarmacologico extends ModelSIGH {

    protected $table = 'FactInsumosSubGrupoFarmacologico';

    protected $primaryKey = 'IdSubGrupoFarmacologico';

    protected $fillable = [
        'Descripcion',
        'IdGrupoFarmacologico',
    ];

    protected $casts = [
        'IdGrupoFarmacologico' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdSubGrupoFarmacologico,
                'text'  => $item->Descripcion,
                'IdGrupoFarmacologico'  => $item->IdGrupoFarmacologico
            ];
        });
    }
}
