<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoReferencia extends ModelSIGH {

    protected $table = 'TiposReferencia';

    protected $primaryKey = 'IdTipoReferencia';

    const MINSA = 1;

    const NO_MINSA = 2;

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoReferencia,
                'text'  => $item->Descripcion
            ];
        });
    }
}
