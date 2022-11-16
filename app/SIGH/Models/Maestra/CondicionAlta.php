<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class CondicionAlta extends ModelSIGH {

    protected $table = 'TiposCondicionAlta';

    protected $primaryKey = 'IdCondicionAlta';

    protected $fillable = [
        'Descripcion',
        'codigoCondicionAltaSEM',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionAlta,
                'text'  => $item->Descripcion,
                'text2'  => $item->IdCondicionAlta.' - '.$item->Descripcion,
            ];
        });
    }
}
