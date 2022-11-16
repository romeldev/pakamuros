<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class NumeracionHistoria extends ModelSIGH {

    protected $table = 'TiposNumeracionHistoria';

    protected $primaryKey = 'IdTipoNumeracion';

    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [
        'IdTipoNumeracion' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoNumeracion,
                'text'  => $item->Descripcion
            ];
        });
    }
}
