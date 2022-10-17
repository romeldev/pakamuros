<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class TipoVehiculo extends ModelSIGH {

    protected $table = 'EmergenciaTipoVehiculo';

    protected $primaryKey = 'IdTipoVehiculo';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoVehiculo,
                'text'  => $item->Descripcion
            ];
        });
    }
}
