<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class AreaTramitaSeguro extends ModelSIGH {

    protected $table = 'AreaTramitaSeguros';

    protected $primaryKey = 'idAreaTramitaSeguros';

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idAreaTramitaSeguros,
                'text'  => $item->Descripcion
            ];
        });
    }
}
