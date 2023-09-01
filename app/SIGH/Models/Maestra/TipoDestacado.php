<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoDestacado extends ModelSIGH {

    protected $table = 'TiposDestacados';

    protected $primaryKey = 'idDestacado';

    protected $fillable = [
        'Destacado',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idDestacado,
                'text'  => $item->Destacado
            ];
        });
    }
}
