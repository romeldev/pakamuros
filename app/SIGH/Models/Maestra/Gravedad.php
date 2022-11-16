<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class Gravedad extends ModelSIGH {

    protected $table = 'TiposGravedadAtencion';

    protected $primaryKey = 'IdTipoGravedad';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoGravedad,
                'text'  => $item->Descripcion
            ];
        });
    }
}
