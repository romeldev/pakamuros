<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class Pais extends ModelSIGH {

    protected $table = 'Paises';

    protected $primaryKey = 'IdPais';

    protected $fillable = [
        'Codigo',
        'Nombre',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdPais,
                'text'  => $item->Nombre
            ];
        });
    }
}
