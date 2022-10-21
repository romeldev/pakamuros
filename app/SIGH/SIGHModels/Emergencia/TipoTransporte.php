<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class TipoTransporte extends ModelSIGH {

    protected $table = 'EmergenciaTipoTransporte';

    protected $primaryKey = 'IdTipoTransporte';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoTransporte,
                'text'  => $item->Descripcion
            ];
        });
    }
}
