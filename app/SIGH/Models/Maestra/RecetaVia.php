<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class RecetaVia extends ModelSIGH {

    protected $table = 'RecetaViaAdministracion';

    protected $primaryKey = 'IdViaAdministracion';

    protected $fillable = [
        'Descripcion',
        'IdCategoria',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdViaAdministracion,
                'text'  => $item->Descripcion
            ];
        });
    }
}
