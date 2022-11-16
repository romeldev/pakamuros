<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class TipoReferencia extends ModelSIGH {

    protected $table = 'TiposReferencia';

    protected $primaryKey = 'IdTipoReferencia';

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
