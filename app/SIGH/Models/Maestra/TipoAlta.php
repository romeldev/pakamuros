<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class TipoAlta extends ModelSIGH {

    protected $table = 'TiposAlta';

    protected $primaryKey = 'IdTipoAlta';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoAlta,
                'text'  => $item->Descripcion,
                'text2'  => $item->IdTipoAlta.' = '.$item->Descripcion,
            ];
        });
    }
}
