<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class Ocupacion extends ModelSIGH {

    protected $table = 'TiposOcupacion';

    protected $primaryKey = 'IdTipoOcupacion';

    protected $fillable = [
        'descripcion',
        'lolcli',
    ];

    protected $casts = [
        'IdTipoOcupacion' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoOcupacion,
                'text'  => $item->descripcion
            ];
        });
    }
}
