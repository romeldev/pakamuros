<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class TipoServicio extends ModelSIGH {

    protected $table = 'TiposServicio';

    protected $primaryKey = 'IdTipoServicio';

    protected $fillable = [
        'Descripcion',
        'Abreviatura',
        'Color',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoServicio,
                'text'  => $item->Descripcion
            ];
        });
    }
}
