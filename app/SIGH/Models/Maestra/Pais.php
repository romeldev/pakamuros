<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class Pais extends ModelSIGH {

    protected $table = 'Paises';

    protected $primaryKey = 'IdPais';

    const PERU = 166;

    protected $fillable = [
        'Codigo',
        'Nombre',
        'CodigoDiabetes'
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
